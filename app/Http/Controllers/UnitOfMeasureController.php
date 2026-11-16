<?php

namespace App\Http\Controllers;

use App\Models\UnitOfMeasure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitOfMeasureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $escapedSearch = $search ? $this->escapeLike($search) : null;

        $uoms = UnitOfMeasure::query()
            ->withCount('products')
            ->when($escapedSearch, function ($query, $escapedSearch) {
                $query->where('code', 'like', "%{$escapedSearch}%")
                    ->orWhere('name', 'like', "%{$escapedSearch}%");
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.uom.index', compact('uoms', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.uom.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:units_of_measure,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        UnitOfMeasure::create($validated);

        return redirect()
            ->route('units-of-measure.index')
            ->with('success', 'Satuan (UOM) berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(UnitOfMeasure $unitsOfMeasure)
    {
        return redirect()->route('units-of-measure.edit', $unitsOfMeasure);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UnitOfMeasure $unitsOfMeasure)
    {
        return view('pages.uom.edit', ['uom' => $unitsOfMeasure]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UnitOfMeasure $unitsOfMeasure)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('units_of_measure', 'code')->ignore($unitsOfMeasure->id),
            ],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $unitsOfMeasure->update($validated);

        return redirect()
            ->route('units-of-measure.index')
            ->with('success', 'Satuan (UOM) berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UnitOfMeasure $unitsOfMeasure)
    {
        if (
            $unitsOfMeasure->products()->exists()
            || $unitsOfMeasure->productUomConversions()->exists()
            || $unitsOfMeasure->stockInDetails()->exists()
            || $unitsOfMeasure->stockOutDetails()->exists()
        ) {
            return redirect()
                ->route('units-of-measure.index')
                ->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh produk, konversi satuan, atau transaksi.');
        }

        $unitsOfMeasure->delete();

        return redirect()
            ->route('units-of-measure.index')
            ->with('success', 'Satuan (UOM) berhasil dihapus.');
    }
}
