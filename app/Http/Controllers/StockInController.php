<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockInDetail;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $supplierId = $request->query('supplier_id');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $suppliers = Supplier::orderBy('name')->get();

        $stockIns = StockIn::query()
            ->with(['supplier', 'user', 'details.product.uom', 'details.uom'])
            ->withCount('details')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('doc_no', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%")
                        ->orWhereHas('supplier', function ($sq) use ($search) {
                            $sq->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('details.product', function ($pq) use ($search) {
                            $pq->where('name', 'like', "%{$search}%")
                                ->orWhere('sku', 'like', "%{$search}%");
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
        $prefix = 'IN-'.date('Ym').'-';
        $lastDoc = StockIn::where('doc_no', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('doc_no');

        if ($lastDoc) {
            $lastNumber = (int) substr($lastDoc, strlen($prefix));
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }
        $defaultDocNo = $prefix.$nextNumber;

        return view('pages.stock-in.create', compact('suppliers', 'products', 'defaultDocNo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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
                $totalAmount += round((float) $item['qty'] * (float) $item['unit_price'], 2);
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
                $unitPrice = (float) $item['unit_price'];
                $subtotal = round($qty * $unitPrice, 2);
                $baseUnitPrice = $baseQty > 0 ? ($subtotal / $baseQty) : 0;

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

                // Update Weighted Moving Average Cost and Stock in Base UOM
                $currentStock = (float) $product->current_stock;
                $currentCost = (float) $product->cost_price;

                $newStock = round($currentStock + $baseQty, 4);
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
        DB::transaction(function () use ($stockIn) {
            // Rollback stok produk dalam satuan dasar (base_qty)
            foreach ($stockIn->details as $detail) {
                $rollbackQty = (float) $detail->base_qty > 0 ? (float) $detail->base_qty : (float) $detail->qty;
                Product::where('id', $detail->product_id)->decrement('current_stock', $rollbackQty);
            }

            // Hapus detail dan header (cascade)
            $stockIn->delete();
        });

        return redirect()
            ->route('stock-ins.index')
            ->with('success', 'Transaksi Stok Masuk berhasil dibatalkan/dihapus dan mutasi stok telah dikembalikan.');
    }
}
