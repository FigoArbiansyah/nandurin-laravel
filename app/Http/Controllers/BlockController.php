<?php

namespace App\Http\Controllers;

use App\Models\Block;
use Illuminate\Http\Request;

class BlockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $blocks = Block::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('division', 'like', "%{$search}%")
                    ->orWhere('crop_type', 'like', "%{$search}%")
                    ->orWhere('area_ha', 'like', "%{$search}%");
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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'division' => ['required', 'string', 'max:255'],
            'area_ha' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'crop_type' => ['required', 'string', 'max:255'],
        ]);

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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'division' => ['required', 'string', 'max:255'],
            'area_ha' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'crop_type' => ['required', 'string', 'max:255'],
        ]);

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
        $block->delete();

        return redirect()
            ->route('blocks.index')
            ->with('success', 'Data Blok berhasil dihapus.');
    }
}
