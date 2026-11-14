<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\UnitOfMeasure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category_id');
        $uomId = $request->query('uom_id');

        $categories = ProductCategory::orderBy('name')->get();
        $uoms = UnitOfMeasure::orderBy('name')->get();

        $products = Product::query()
            ->with(['category', 'uom'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('uom', function ($uq) use ($search) {
                            $uq->where('code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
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
        $validated = $request->validate([
            'category_id' => ['required', 'exists:product_categories,id'],
            'uom_id' => ['required', 'exists:units_of_measure,id'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:255'],
            'cost_price' => ['nullable', 'numeric', 'min:0', 'max:99999999999.99'],
            'current_stock' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'min_stock' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
        ]);

        $validated['cost_price'] = $validated['cost_price'] ?? 0;
        $validated['last_purchase_price'] = $validated['cost_price'];

        Product::create($validated);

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
        $categories = ProductCategory::orderBy('name')->get();
        $uoms = UnitOfMeasure::orderBy('name')->get();

        return view('pages.product.edit', compact('product', 'categories', 'uoms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:product_categories,id'],
            'uom_id' => ['required', 'exists:units_of_measure,id'],
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'cost_price' => ['nullable', 'numeric', 'min:0', 'max:99999999999.99'],
            'current_stock' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'min_stock' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
        ]);

        $validated['cost_price'] = $validated['cost_price'] ?? $product->cost_price;

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
