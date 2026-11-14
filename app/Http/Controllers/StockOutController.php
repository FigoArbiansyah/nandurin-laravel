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
            ->with(['block', 'user', 'details.product.uom'])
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
        $products = Product::with(['category', 'uom'])->orderBy('name')->get();

        // Generate nomor dokumen default OUT-YYYYMM-XXXX
        $prefix = 'OUT-' . date('Ym') . '-';
        $lastDoc = StockOut::where('doc_no', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('doc_no');

        if ($lastDoc) {
            $lastNumber = (int) substr($lastDoc, strlen($prefix));
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }
        $defaultDocNo = $prefix . $nextNumber;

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
            'items.*.qty' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
        ], [
            'items.required' => 'Minimal masukkan satu barang pada transaksi pengeluaran stok.',
            'items.min' => 'Minimal masukkan satu barang pada transaksi pengeluaran stok.',
            'items.*.product_id.required' => 'Pilih produk untuk setiap baris.',
            'items.*.qty.required' => 'Jumlah (Qty) wajib diisi.',
            'items.*.qty.min' => 'Jumlah (Qty) minimal 0.01.',
        ]);

        // Validasi stok mencukupi
        $productTotals = [];
        foreach ($validated['items'] as $item) {
            $pid = $item['product_id'];
            $productTotals[$pid] = ($productTotals[$pid] ?? 0) + (float) $item['qty'];
        }

        foreach ($productTotals as $productId => $totalQty) {
            $product = Product::findOrFail($productId);
            if ((float) $product->current_stock < $totalQty) {
                throw ValidationException::withMessages([
                    'items' => ["Stok untuk produk '{$product->name}' tidak mencukupi! Tersedia: {$product->current_stock}, diminta: {$totalQty}."],
                ]);
            }
        }

        DB::transaction(function () use ($validated, $request) {
            $totalCost = 0;
            $detailsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);
                $qty = (float) $item['qty'];
                $unitCost = (float) $product->cost_price;
                $subtotalCost = $qty * $unitCost;
                $totalCost += $subtotalCost;

                $detailsData[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'unit_cost' => $unitCost,
                    'subtotal_cost' => $subtotalCost,
                ];

                // Kurangi stok produk
                $product->current_stock = (float) $product->current_stock - $qty;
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
                    'qty' => $detail['qty'],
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
        $stockOut->load(['block', 'user', 'details.product.uom', 'details.product.category']);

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
            // Kembalikan stok produk yang telah dikeluarkan (+qty)
            foreach ($stockOut->details as $detail) {
                Product::where('id', $detail->product_id)->increment('current_stock', $detail->qty);
            }

            // Hapus detail dan header
            $stockOut->delete();
        });

        return redirect()
            ->route('stock-outs.index')
            ->with('success', 'Transaksi Stok Keluar berhasil dibatalkan/dihapus dan stok produk telah dikembalikan.');
    }
}
