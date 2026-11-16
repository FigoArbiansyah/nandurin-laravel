<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\UnitOfMeasure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $escapedSearch = $search ? $this->escapeLike($search) : null;
        $categoryId = $request->query('category_id');
        $uomId = $request->query('uom_id');

        $categories = ProductCategory::orderBy('name')->get();
        $uoms = UnitOfMeasure::orderBy('name')->get();

        $products = Product::query()
            ->with(['category', 'uom', 'uomConversions.uom'])
            ->withCount('uomConversions')
            ->when($escapedSearch, function ($query, $escapedSearch) {
                $query->where(function ($q) use ($escapedSearch) {
                    $q->where('name', 'like', "%{$escapedSearch}%")
                        ->orWhere('sku', 'like', "%{$escapedSearch}%")
                        ->orWhereHas('category', function ($cq) use ($escapedSearch) {
                            $cq->where('name', 'like', "%{$escapedSearch}%");
                        })
                        ->orWhereHas('uom', function ($uq) use ($escapedSearch) {
                            $uq->where('code', 'like', "%{$escapedSearch}%")
                                ->orWhere('name', 'like', "%{$escapedSearch}%");
                        });
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($uomId, function ($query, $uomId) {
                $query->where('uom_id', $uomId);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.product.index', compact('products', 'categories', 'uoms', 'search', 'categoryId', 'uomId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ProductCategory::orderBy('name')->get();
        $uoms = UnitOfMeasure::orderBy('name')->get();

        return view('pages.product.create', compact('categories', 'uoms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateProductRequest($request);

        $validated['cost_price'] = $validated['cost_price'] ?? 0;
        $validated['last_purchase_price'] = $validated['cost_price'];
        $conversions = $validated['uom_conversions'] ?? [];
        unset($validated['uom_conversions']);

        DB::transaction(function () use ($validated, $conversions) {
            $product = Product::create($validated);
            $this->syncUomConversions($product, $conversions);
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return redirect()->route('products.edit', $product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $product->load('uomConversions.uom');
        $categories = ProductCategory::orderBy('name')->get();
        $uoms = UnitOfMeasure::orderBy('name')->get();
        $hasStockTransactions = $product->hasStockTransactions();

        return view('pages.product.edit', compact('product', 'categories', 'uoms', 'hasStockTransactions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProductRequest($request, $product);

        if ($product->hasStockTransactions()) {
            if ((int) $validated['uom_id'] !== (int) $product->uom_id) {
                throw ValidationException::withMessages([
                    'uom_id' => 'Satuan dasar tidak dapat diubah karena produk sudah memiliki riwayat transaksi stok.',
                ]);
            }

            if (abs((float) $validated['current_stock'] - (float) $product->current_stock) > 0.00001) {
                throw ValidationException::withMessages([
                    'current_stock' => 'Stok saat ini tidak dapat diubah langsung karena produk sudah memiliki riwayat transaksi stok. Gunakan transaksi stok atau penyesuaian stok.',
                ]);
            }
        }

        $validated['cost_price'] = $validated['cost_price'] ?? $product->cost_price;
        $conversions = $validated['uom_conversions'] ?? [];
        unset($validated['uom_conversions']);

        DB::transaction(function () use ($product, $validated, $conversions) {
            $product->update($validated);
            $this->syncUomConversions($product, $conversions);
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->hasStockTransactions()) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi stok.');
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Validate product fields and optional alternative UOM conversions.
     *
     * @return array<string, mixed>
     */
    private function validateProductRequest(Request $request, ?Product $product = null): array
    {
        $filteredConversions = collect($request->input('uom_conversions', []))
            ->filter(function ($row): bool {
                if (! is_array($row)) {
                    return false;
                }

                $hasUom = isset($row['uom_id']) && $row['uom_id'] !== '' && $row['uom_id'] !== null;
                $hasFactor = isset($row['conversion_factor']) && $row['conversion_factor'] !== '' && $row['conversion_factor'] !== null;

                return $hasUom || $hasFactor;
            })
            ->values()
            ->all();

        $request->merge([
            'sku' => strtoupper(trim((string) $request->input('sku'))),
            'uom_conversions' => $filteredConversions,
        ]);

        $skuUniqueRule = Rule::unique('products', 'sku');
        if ($product) {
            $skuUniqueRule->ignore($product->id);
        }

        return $request->validate([
            'category_id' => ['required', 'exists:product_categories,id'],
            'uom_id' => ['required', 'exists:units_of_measure,id'],
            'sku' => ['required', 'string', 'max:50', $skuUniqueRule],
            'name' => ['required', 'string', 'max:255'],
            'cost_price' => ['nullable', 'numeric', 'min:0', 'max:99999999999.99'],
            'current_stock' => ['required', 'numeric', 'min:0', 'max:999999999.9999'],
            'min_stock' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'uom_conversions' => ['nullable', 'array'],
            'uom_conversions.*.uom_id' => ['required', 'exists:units_of_measure,id', 'different:uom_id', 'distinct'],
            'uom_conversions.*.conversion_factor' => ['required', 'numeric', 'gt:0', 'max:999999999.999999'],
        ], [
            'uom_conversions.*.uom_id.required' => 'Pilih satuan alternatif pada setiap baris konversi.',
            'uom_conversions.*.uom_id.different' => 'Satuan alternatif tidak boleh sama dengan satuan dasar produk.',
            'uom_conversions.*.uom_id.distinct' => 'Satuan alternatif tidak boleh duplikat.',
            'uom_conversions.*.conversion_factor.required' => 'Faktor konversi wajib diisi.',
            'uom_conversions.*.conversion_factor.gt' => 'Faktor konversi harus lebih besar dari 0.',
        ]);
    }

    /**
     * Replace the product's alternative UOM conversions.
     *
     * @param  array<int, array{uom_id: int|string, conversion_factor: float|string}>  $conversions
     */
    private function syncUomConversions(Product $product, array $conversions): void
    {
        $product->uomConversions()->delete();

        foreach ($conversions as $conversion) {
            $product->uomConversions()->create([
                'uom_id' => (int) $conversion['uom_id'],
                'conversion_factor' => (float) $conversion['conversion_factor'],
            ]);
        }
    }
}
