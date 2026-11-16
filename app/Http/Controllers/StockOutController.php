<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\Product;
use App\Models\StockOut;
use App\Models\StockOutDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockOutController extends Controller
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
        $blockId = $request->query('block_id');
        $dateRange = $this->parseDateRange($request);
        $startDate = $dateRange['start_date'];
        $endDate = $dateRange['end_date'];

        $blocks = Block::orderBy('name')->get();

        $stockOuts = StockOut::query()
            ->with(['block', 'user', 'details.product.uom', 'details.uom'])
            ->withCount('details')
            ->when($dateRange['invalid'], fn ($query) => $query->whereRaw('1 = 0'))
            ->when($escapedSearch, function ($query, $escapedSearch) {
                $query->where(function ($q) use ($escapedSearch) {
                    $q->where('doc_no', 'like', "%{$escapedSearch}%")
                        ->orWhere('purpose', 'like', "%{$escapedSearch}%")
                        ->orWhere('notes', 'like', "%{$escapedSearch}%")
                        ->orWhereHas('block', function ($bq) use ($escapedSearch) {
                            $bq->where('name', 'like', "%{$escapedSearch}%")
                                ->orWhere('division', 'like', "%{$escapedSearch}%");
                        })
                        ->orWhereHas('details.product', function ($pq) use ($escapedSearch) {
                            $pq->where('name', 'like', "%{$escapedSearch}%")
                                ->orWhere('sku', 'like', "%{$escapedSearch}%");
                        });
                });
            })
            ->when($blockId, function ($query, $blockId) {
                $query->where('block_id', $blockId);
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

        return view('pages.stock-out.index', compact('stockOuts', 'blocks', 'search', 'blockId', 'startDate', 'endDate'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $blocks = Block::orderBy('name')->get();
        $products = Product::with(['category', 'uom', 'uomConversions.uom'])
            ->orderBy('name')
            ->get()
            ->each
            ->append('available_uoms');

        // Generate nomor dokumen default OUT-YYYYMM-XXXX
        $defaultDocNo = $this->generateNextDocNo(StockOut::class, 'OUT-'.date('Ym').'-');

        return view('pages.stock-out.create', compact('blocks', 'products', 'defaultDocNo'));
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
            'doc_no' => ['required', 'string', 'max:50', 'unique:stock_outs,doc_no'],
            'block_id' => ['required', 'exists:blocks,id'],
            'date' => ['required', 'date'],
            'purpose' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.uom_id' => ['nullable', 'exists:units_of_measure,id'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
        ], [
            'items.required' => 'Minimal masukkan satu barang pada transaksi pengeluaran stok.',
            'items.min' => 'Minimal masukkan satu barang pada transaksi pengeluaran stok.',
            'items.*.product_id.required' => 'Pilih produk untuk setiap baris.',
            'items.*.qty.required' => 'Jumlah (Qty) wajib diisi.',
            'items.*.qty.min' => 'Jumlah (Qty) minimal 0.01.',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $totalCost = 0;
            $detailsData = [];
            $lockedProducts = [];
            $baseTotalsByProduct = [];

            foreach ($validated['items'] as $item) {
                $productId = (int) $item['product_id'];

                if (! isset($lockedProducts[$productId])) {
                    $lockedProducts[$productId] = Product::with(['uom', 'uomConversions'])
                        ->lockForUpdate()
                        ->findOrFail($productId);
                }

                $product = $lockedProducts[$productId];
                $uomId = ! empty($item['uom_id']) ? (int) $item['uom_id'] : (int) $product->uom_id;
                $factor = $product->resolveConversionFactor($uomId);

                $qty = (float) $item['qty'];
                $baseQty = round($qty * $factor, 4);
                if ($baseQty <= 0) {
                    throw ValidationException::withMessages([
                        'items' => ["Hasil konversi kuantitas untuk produk '{$product->name}' terlalu kecil (0 pada satuan dasar)."],
                    ]);
                }

                if ($baseQty > self::MAX_STOCK_DECIMAL) {
                    throw ValidationException::withMessages([
                        'items' => ["Kuantitas hasil konversi untuk produk '{$product->name}' melebihi batas maksimum."],
                    ]);
                }

                $baseTotalsByProduct[$productId] = round(($baseTotalsByProduct[$productId] ?? 0) + $baseQty, 4);

                $unitCost = round((float) $product->cost_price * $factor, 2);
                $subtotalCost = round($baseQty * (float) $product->cost_price, 2);
                if ($unitCost > self::MAX_MONEY_DECIMAL || $subtotalCost > self::MAX_MONEY_DECIMAL) {
                    throw ValidationException::withMessages([
                        'items' => ["Nilai biaya HPP untuk produk '{$product->name}' melebihi batas maksimum sistem."],
                    ]);
                }

                $totalCost = round($totalCost + $subtotalCost, 2);
                if ($totalCost > self::MAX_MONEY_DECIMAL) {
                    throw ValidationException::withMessages([
                        'items' => ['Total biaya pengeluaran melebihi batas maksimum sistem.'],
                    ]);
                }

                $detailsData[] = [
                    'product_id' => $productId,
                    'uom_id' => $uomId,
                    'qty' => $qty,
                    'conversion_factor' => $factor,
                    'base_qty' => $baseQty,
                    'unit_cost' => $unitCost,
                    'subtotal_cost' => $subtotalCost,
                ];
            }

            // Validasi total pemakaian dalam satuan dasar mencukupi
            foreach ($baseTotalsByProduct as $productId => $totalBaseQty) {
                $product = $lockedProducts[$productId];
                if (round((float) $product->current_stock, 4) < round($totalBaseQty, 4)) {
                    $baseCode = $product->uom?->code ?? '';
                    throw ValidationException::withMessages([
                        'items' => ["Stok untuk produk '{$product->name}' tidak mencukupi! Tersedia: {$product->current_stock} {$baseCode}, diminta: {$totalBaseQty} {$baseCode}."],
                    ]);
                }

                $product->current_stock = round((float) $product->current_stock - $totalBaseQty, 4);
                $product->save();
            }

            $stockOut = StockOut::create([
                'doc_no' => $validated['doc_no'],
                'block_id' => $validated['block_id'],
                'user_id' => $request->user()->id,
                'date' => $validated['date'],
                'total_cost' => $totalCost,
                'purpose' => $validated['purpose'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($detailsData as $detail) {
                StockOutDetail::create([
                    'stock_out_id' => $stockOut->id,
                    'product_id' => $detail['product_id'],
                    'uom_id' => $detail['uom_id'],
                    'qty' => $detail['qty'],
                    'conversion_factor' => $detail['conversion_factor'],
                    'base_qty' => $detail['base_qty'],
                    'unit_cost' => $detail['unit_cost'],
                    'subtotal_cost' => $detail['subtotal_cost'],
                ]);
            }
        });

        return redirect()
            ->route('stock-outs.index')
            ->with('success', 'Transaksi Stok Keluar berhasil disimpan dan stok produk telah dipotong.');
    }

    /**
     * Display the specified resource.
     */
    public function show(StockOut $stockOut)
    {
        $stockOut->load(['block', 'user', 'details.uom', 'details.product.uom', 'details.product.category']);

        return view('pages.stock-out.show', compact('stockOut'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockOut $stockOut)
    {
        return redirect()->route('stock-outs.show', $stockOut);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockOut $stockOut)
    {
        return redirect()->route('stock-outs.show', $stockOut);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockOut $stockOut)
    {
        DB::transaction(function () use ($stockOut) {
            $stockOut->load('details');

            $rollbackByProduct = [];
            foreach ($stockOut->details as $detail) {
                $rollbackQty = (float) $detail->base_qty > 0 ? (float) $detail->base_qty : (float) $detail->qty;
                $rollbackByProduct[$detail->product_id] = round(($rollbackByProduct[$detail->product_id] ?? 0) + $rollbackQty, 4);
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

                $product->current_stock = min(
                    self::MAX_STOCK_DECIMAL,
                    round((float) $product->current_stock + $rollbackQty, 4),
                );
                $product->save();
            }

            $stockOut->delete();
        });

        return redirect()
            ->route('stock-outs.index')
            ->with('success', 'Transaksi Stok Keluar berhasil dibatalkan/dihapus dan stok produk telah dikembalikan.');
    }
}
