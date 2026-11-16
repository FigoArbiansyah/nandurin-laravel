<?php

namespace App\Http\Controllers;

use App\Models\Block;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $escapedSearch = $search ? $this->escapeLike($search) : null;

        $blocks = Block::query()
            ->when($escapedSearch, function ($query, $escapedSearch) {
                $query->where('name', 'like', "%{$escapedSearch}%")
                    ->orWhere('division', 'like', "%{$escapedSearch}%")
                    ->orWhere('crop_type', 'like', "%{$escapedSearch}%")
                    ->orWhere('area_ha', 'like', "%{$escapedSearch}%");
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.block.index', compact('blocks', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.block.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateBlock($request);

        Block::create($validated);

        return redirect()
            ->route('blocks.index')
            ->with('success', 'Data Blok berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Block $block)
    {
        return redirect()->route('blocks.edit', $block);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Block $block)
    {
        return view('pages.block.edit', compact('block'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Block $block)
    {
        $validated = $this->validateBlock($request, $block);

        $block->update($validated);

        return redirect()
            ->route('blocks.index')
            ->with('success', 'Data Blok berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Block $block)
    {
        if ($block->stockOuts()->exists()) {
            return redirect()
                ->route('blocks.index')
                ->with('error', 'Blok lahan tidak dapat dihapus karena masih memiliki riwayat transaksi stok keluar.');
        }

        $block->delete();

        return redirect()
            ->route('blocks.index')
            ->with('success', 'Data Blok berhasil dihapus.');
    }

    /**
     * Validate block fields including unique name per division.
     *
     * @return array<string, mixed>
     */
    private function validateBlock(Request $request, ?Block $block = null): array
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'division' => trim((string) $request->input('division')),
        ]);

        $uniqueRule = Rule::unique('blocks', 'name')
            ->where(fn ($query) => $query->where('division', $request->input('division')));

        if ($block) {
            $uniqueRule->ignore($block->id);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueRule],
            'division' => ['required', 'string', 'max:255'],
            'area_ha' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'crop_type' => ['required', 'string', 'max:255'],
        ], [
            'name.unique' => 'Blok dengan nama dan afdeling tersebut sudah terdaftar.',
        ]);
    }
}
