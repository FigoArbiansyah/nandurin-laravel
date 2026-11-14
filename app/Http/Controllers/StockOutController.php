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
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $blockId = $request->query('block_id');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $blocks = Block::orderBy('name')->get();

        $stockOuts = StockOut::query()
            ->with(['block', 'user', 'details.product.uom', 'details.uom'])
            ->withCount('details')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('doc_no', 'like', "%{$search}%")
                        ->orWhere('purpose', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%")
                        ->orWhereHas('block', function ($bq) use ($search) {
                            $bq->where('name', 'like', "%{$search}%")
                                ->orWhere('division', 'like', "%{$search}%");
                        })
                        ->orWhereHas('details.product', function ($pq) use ($search) {
                            $pq->where('name', 'like', "%{$search}%")
                                ->orWhere('sku', 'like', "%{$search}%");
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
        $prefix = 'OUT-'.date('Ym').'-';
        $lastDoc = StockOut::where('doc_no', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('doc_no');

        if ($lastDoc) {
            $lastNumber = (int) substr($lastDoc, strlen($prefix));
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }
        $defaultDocNo = $prefix.$nextNumber;

        return view('pages.stock-out.create', compact('blocks', 'products', 'defaultDocNo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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
                $baseTotalsByProduct[$productId] = ($baseTotalsByProduct[$productId] ?? 0) + $baseQty;

                $unitCost = round((float) $product->cost_price * $factor, 2);
                $subtotalCost = round($baseQty * (float) $product->cost_price, 2);
                $totalCost += $subtotalCost;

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
                if ((float) $product->current_stock < $totalBaseQty) {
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
            // Kembalikan stok produk dalam satuan dasar (base_qty)
            foreach ($stockOut->details as $detail) {
                $rollbackQty = (float) $detail->base_qty > 0 ? (float) $detail->base_qty : (float) $detail->qty;
                Product::where('id', $detail->product_id)->increment('current_stock', $rollbackQty);
            }

            // Hapus detail dan header
            $stockOut->delete();
        });

        return redirect()
            ->route('stock-outs.index')
            ->with('success', 'Transaksi Stok Keluar berhasil dibatalkan/dihapus dan stok produk telah dikembalikan.');
    }
}
