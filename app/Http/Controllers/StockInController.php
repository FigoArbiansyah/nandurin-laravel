<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockInDetail;
use App\Models\StockOutDetail;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockInController extends Controller
{
    private const MAX_STOCK_DECIMAL = 9999999999.9999;

    private const MAX_MONEY_DECIMAL = 9999999999999.99;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $escapedSearch = $search ? $this->escapeLike($search) : null;
        $supplierId = $request->query('supplier_id');
        $dateRange = $this->parseDateRange($request);
        $startDate = $dateRange['start_date'];
        $endDate = $dateRange['end_date'];

        $suppliers = Supplier::orderBy('name')->get();

        $stockIns = StockIn::query()
            ->with(['supplier', 'user', 'details.product.uom', 'details.uom'])
            ->withCount('details')
            ->when($dateRange['invalid'], fn ($query) => $query->whereRaw('1 = 0'))
            ->when($escapedSearch, function ($query, $escapedSearch) {
                $query->where(function ($q) use ($escapedSearch) {
                    $q->where('doc_no', 'like', "%{$escapedSearch}%")
                        ->orWhere('notes', 'like', "%{$escapedSearch}%")
                        ->orWhereHas('supplier', function ($sq) use ($escapedSearch) {
                            $sq->where('name', 'like', "%{$escapedSearch}%");
                        })
                        ->orWhereHas('details.product', function ($pq) use ($escapedSearch) {
                            $pq->where('name', 'like', "%{$escapedSearch}%")
                                ->orWhere('sku', 'like', "%{$escapedSearch}%");
                        });
                });
            })
            ->when($supplierId, function ($query, $supplierId) {
                $query->where('supplier_id', $supplierId);
            })
            ->when($startDate, function ($query, $startDate) {
                $query->whereDate('date', '>=', $startDate);
            })
            ->when($endDate, function ($query, $endDate) {
                $query->whereDate('date', '<=', $endDate);
            })
            ->latest('date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.stock-in.index', compact('stockIns', 'suppliers', 'search', 'supplierId', 'startDate', 'endDate'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::with(['category', 'uom', 'uomConversions.uom'])
            ->orderBy('name')
            ->get()
            ->each
            ->append('available_uoms');

        // Generate nomor dokumen default IN-YYYYMM-XXXX
        $defaultDocNo = $this->generateNextDocNo(StockIn::class, 'IN-'.date('Ym').'-');

        return view('pages.stock-in.create', compact('suppliers', 'products', 'defaultDocNo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'doc_no' => trim((string) $request->input('doc_no')),
        ]);

        $validated = $request->validate([
            'doc_no' => ['required', 'string', 'max:50', 'unique:stock_ins,doc_no'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.uom_id' => ['nullable', 'exists:units_of_measure,id'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0', 'max:99999999999.99'],
            'items.*.expiry_date' => ['nullable', 'date'],
        ], [
            'items.required' => 'Minimal masukkan satu barang pada transaksi penerimaan stok.',
            'items.min' => 'Minimal masukkan satu barang pada transaksi penerimaan stok.',
            'items.*.product_id.required' => 'Pilih produk untuk setiap baris.',
            'items.*.qty.required' => 'Jumlah (Qty) wajib diisi.',
            'items.*.qty.min' => 'Jumlah (Qty) minimal 0.01.',
            'items.*.unit_price.required' => 'Harga beli satuan wajib diisi.',
            'items.*.unit_price.min' => 'Harga beli satuan tidak boleh negatif.',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $subtotal = round((float) $item['qty'] * (float) $item['unit_price'], 2);
                if ($subtotal > self::MAX_MONEY_DECIMAL) {
                    throw ValidationException::withMessages([
                        'items' => ['Subtotal harga pada salah satu baris melebihi batas maksimum yang diizinkan.'],
                    ]);
                }
                $totalAmount += $subtotal;
            }

            if ($totalAmount > self::MAX_MONEY_DECIMAL) {
                throw ValidationException::withMessages([
                    'items' => ['Total nilai faktur melebihi batas maksimum yang diizinkan.'],
                ]);
            }

            $stockIn = StockIn::create([
                'doc_no' => $validated['doc_no'],
                'supplier_id' => $validated['supplier_id'],
                'user_id' => $request->user()->id,
                'date' => $validated['date'],
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $product = Product::with('uomConversions')->lockForUpdate()->findOrFail($item['product_id']);
                $uomId = ! empty($item['uom_id']) ? (int) $item['uom_id'] : (int) $product->uom_id;
                $factor = $product->resolveConversionFactor($uomId);

                $qty = (float) $item['qty'];
                $baseQty = round($qty * $factor, 4);
                if ($baseQty <= 0) {
                    throw ValidationException::withMessages([
                        'items' => ["Hasil konversi kuantitas untuk produk '{$product->name}' terlalu kecil (0 pada satuan dasar)."],
                    ]);
                }

                $unitPrice = (float) $item['unit_price'];
                $subtotal = round($qty * $unitPrice, 2);
                $baseUnitPrice = $subtotal / $baseQty;

                if ($baseQty > self::MAX_STOCK_DECIMAL) {
                    throw ValidationException::withMessages([
                        'items' => ["Kuantitas hasil konversi untuk produk '{$product->name}' melebihi batas kapasitas stok."],
                    ]);
                }

                if (round($baseUnitPrice, 2) > self::MAX_MONEY_DECIMAL) {
                    throw ValidationException::withMessages([
                        'items' => ["Harga per satuan dasar untuk produk '{$product->name}' melebihi batas maksimum."],
                    ]);
                }

                // Update Weighted Moving Average Cost and Stock in Base UOM
                $currentStock = (float) $product->current_stock;
                $currentCost = (float) $product->cost_price;

                $newStock = round($currentStock + $baseQty, 4);
                if ($newStock > self::MAX_STOCK_DECIMAL) {
                    throw ValidationException::withMessages([
                        'items' => ["Total stok akhir untuk produk '{$product->name}' melebihi batas maksimum sistem."],
                    ]);
                }

                StockInDetail::create([
                    'stock_in_id' => $stockIn->id,
                    'product_id' => $product->id,
                    'uom_id' => $uomId,
                    'qty' => $qty,
                    'conversion_factor' => $factor,
                    'base_qty' => $baseQty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                    'expiry_date' => $item['expiry_date'] ?? null,
                ]);

                if ($newStock > 0) {
                    $newCost = (($currentStock * $currentCost) + $subtotal) / $newStock;
                } else {
                    $newCost = $baseUnitPrice;
                }

                $product->current_stock = $newStock;
                $product->cost_price = round($newCost, 2);
                $product->last_purchase_price = round($baseUnitPrice, 2);
                $product->save();
            }
        });

        return redirect()
            ->route('stock-ins.index')
            ->with('success', 'Transaksi Stok Masuk berhasil disimpan dan stok produk telah diperbarui.');
    }

    /**
     * Display the specified resource.
     */
    public function show(StockIn $stockIn)
    {
        $stockIn->load(['supplier', 'user', 'details.uom', 'details.product.uom', 'details.product.category']);

        return view('pages.stock-in.show', compact('stockIn'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockIn $stockIn)
    {
        return redirect()->route('stock-ins.show', $stockIn);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockIn $stockIn)
    {
        return redirect()->route('stock-ins.show', $stockIn);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockIn $stockIn)
    {
        $errorMessage = DB::transaction(function () use ($stockIn): ?string {
            $stockIn->load('details');

            $rollbackByProduct = [];
            $deletedSubtotalByProduct = [];

            foreach ($stockIn->details as $detail) {
                $qty = (float) $detail->base_qty > 0 ? (float) $detail->base_qty : (float) $detail->qty;
                $rollbackByProduct[$detail->product_id] = round(($rollbackByProduct[$detail->product_id] ?? 0) + $qty, 4);
                $deletedSubtotalByProduct[$detail->product_id] = round(($deletedSubtotalByProduct[$detail->product_id] ?? 0) + (float) $detail->subtotal, 2);
            }

            ksort($rollbackByProduct);

            $lockedProducts = Product::query()
                ->whereKey(array_keys($rollbackByProduct))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($rollbackByProduct as $productId => $rollbackQty) {
                $product = $lockedProducts->get($productId);
                if (! $product) {
                    continue;
                }

                $currentStock = round((float) $product->current_stock, 4);
                if ($currentStock < $rollbackQty) {
                    return "Transaksi '{$stockIn->doc_no}' tidak dapat dibatalkan karena sebagian stok produk '{$product->name}' sudah terpakai (tersedia: {$product->current_stock}, dibutuhkan rollback: {$rollbackQty}).";
                }
            }

            $stockIn->delete();

            foreach ($rollbackByProduct as $productId => $rollbackQty) {
                $product = $lockedProducts->get($productId);
                if (! $product) {
                    continue;
                }

                $oldStock = round((float) $product->current_stock, 4);
                $oldCost = (float) $product->cost_price;
                $newStock = max(0.0, round($oldStock - $rollbackQty, 4));
                $deletedSubtotal = (float) ($deletedSubtotalByProduct[$productId] ?? 0);

                $this->recalculateProductCostFromHistory($product, $newStock, $oldStock, $oldCost, $deletedSubtotal);
            }

            return null;
        });

        if ($errorMessage !== null) {
            return redirect()
                ->route('stock-ins.index')
                ->with('error', $errorMessage);
        }

        return redirect()
            ->route('stock-ins.index')
            ->with('success', 'Transaksi Stok Masuk berhasil dibatalkan/dihapus dan mutasi stok serta HPP telah dikembalikan.');
    }

    /**
     * Recalculate product cost_price and last_purchase_price from remaining stock-in history.
     */
    private function recalculateProductCostFromHistory(
        Product $product,
        float $newStock,
        float $oldStock,
        float $oldCost,
        float $deletedSubtotal,
    ): void {
        $remainingIns = StockInDetail::query()
            ->join('stock_ins', 'stock_ins.id', '=', 'stock_in_details.stock_in_id')
            ->where('stock_in_details.product_id', $product->id)
            ->orderBy('stock_ins.date')
            ->orderBy('stock_ins.id')
            ->orderBy('stock_in_details.id')
            ->select([
                'stock_in_details.id',
                'stock_in_details.qty',
                'stock_in_details.base_qty',
                'stock_in_details.subtotal',
                'stock_ins.date as tx_date',
                'stock_ins.id as tx_id',
            ])
            ->get();

        if ($remainingIns->isEmpty()) {
            if ($newStock <= 0) {
                $product->current_stock = 0;
                $product->cost_price = 0;
                $product->last_purchase_price = 0;
            } else {
                $remainingValue = ($oldStock * $oldCost) - $deletedSubtotal;
                $restoredCost = $remainingValue > 0 ? round($remainingValue / $newStock, 2) : 0;
                $product->current_stock = $newStock;
                $product->cost_price = $restoredCost;
                $product->last_purchase_price = $restoredCost;
            }

            $product->save();

            return;
        }

        $remainingOuts = StockOutDetail::query()
            ->join('stock_outs', 'stock_outs.id', '=', 'stock_out_details.stock_out_id')
            ->where('stock_out_details.product_id', $product->id)
            ->orderBy('stock_outs.date')
            ->orderBy('stock_outs.id')
            ->orderBy('stock_out_details.id')
            ->select([
                'stock_out_details.id',
                'stock_out_details.qty',
                'stock_out_details.base_qty',
                'stock_outs.date as tx_date',
                'stock_outs.id as tx_id',
            ])
            ->get();

        $totalInQty = (float) $remainingIns->sum(
            fn ($detail): float => (float) $detail->base_qty > 0 ? (float) $detail->base_qty : (float) $detail->qty
        );
        $totalOutQty = (float) $remainingOuts->sum(
            fn ($detail): float => (float) $detail->base_qty > 0 ? (float) $detail->base_qty : (float) $detail->qty
        );

        $initialStock = round($newStock - $totalInQty + $totalOutQty, 4);
        $runningStock = $initialStock > 0 ? $initialStock : 0.0;
        $runningCost = 0.0;

        if ($runningStock > 0) {
            $unaccountedValue = ($oldStock * $oldCost) - $deletedSubtotal - (float) $remainingIns->sum('subtotal');
            if ($remainingOuts->isEmpty() && $unaccountedValue > 0) {
                $runningCost = $unaccountedValue / $runningStock;
            } else {
                $firstIn = $remainingIns->first();
                $firstQty = (float) $firstIn->base_qty > 0 ? (float) $firstIn->base_qty : (float) $firstIn->qty;
                $runningCost = $firstQty > 0 ? ((float) $firstIn->subtotal / $firstQty) : 0.0;
            }
        }

        $events = [];
        foreach ($remainingIns as $detail) {
            $baseQty = (float) $detail->base_qty > 0 ? (float) $detail->base_qty : (float) $detail->qty;
            $events[] = [
                'date' => (string) $detail->tx_date,
                'priority' => 0,
                'tx_id' => (int) $detail->tx_id,
                'detail_id' => (int) $detail->id,
                'type' => 'in',
                'base_qty' => $baseQty,
                'subtotal' => (float) $detail->subtotal,
            ];
        }

        foreach ($remainingOuts as $detail) {
            $baseQty = (float) $detail->base_qty > 0 ? (float) $detail->base_qty : (float) $detail->qty;
            $events[] = [
                'date' => (string) $detail->tx_date,
                'priority' => 1,
                'tx_id' => (int) $detail->tx_id,
                'detail_id' => (int) $detail->id,
                'type' => 'out',
                'base_qty' => $baseQty,
                'subtotal' => 0.0,
            ];
        }

        usort($events, static function (array $a, array $b): int {
            return [$a['date'], $a['priority'], $a['tx_id'], $a['detail_id']]
                <=> [$b['date'], $b['priority'], $b['tx_id'], $b['detail_id']];
        });

        $lastPurchasePrice = 0.0;

        foreach ($events as $event) {
            if ($event['type'] === 'in') {
                $inQty = $event['base_qty'];
                $inSubtotal = $event['subtotal'];
                $inBasePrice = $inQty > 0 ? ($inSubtotal / $inQty) : 0.0;
                $nextStock = round($runningStock + $inQty, 4);

                if ($nextStock > 0) {
                    $runningCost = (($runningStock * $runningCost) + $inSubtotal) / $nextStock;
                } else {
                    $runningCost = $inBasePrice;
                }

                $runningStock = $nextStock;
                $lastPurchasePrice = round($inBasePrice, 2);
            } else {
                $runningStock = max(0.0, round($runningStock - $event['base_qty'], 4));
            }
        }

        $product->current_stock = $newStock;
        $product->cost_price = round(max(0.0, $runningCost), 2);
        $product->last_purchase_price = $lastPurchasePrice;
        $product->save();
    }
}
