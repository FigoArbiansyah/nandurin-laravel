@extends('layouts.main')

@section('title', 'Data Produk')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Katalog Produk &amp; Saprotan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                Kelola master pupuk, pestisida, benih, dan sarana produksi perkebunan.
            </p>
        </div>
        <div>
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 transition-colors">
                <i class="fas fa-plus mr-2 text-lime-400"></i> Tambah Produk Baru
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 space-y-5">
        
        <!-- Filter & Search Toolbar -->
        <form action="{{ route('products.index') }}" method="GET">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Filter Kategori -->
                    <select name="category_id" onchange="this.form.submit()" aria-label="Filter berdasarkan kategori"
                            class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ ($categoryId ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Filter Satuan -->
                    <select name="uom_id" onchange="this.form.submit()" aria-label="Filter berdasarkan satuan"
                            class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900">
                        <option value="">Semua Satuan</option>
                        @foreach ($uoms as $u)
                            <option value="{{ $u->id }}" {{ ($uomId ?? '') == $u->id ? 'selected' : '' }}>
                                {{ $u->code }} - {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Search Input -->
                <div class="relative w-full md:w-72">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                           placeholder="Cari SKU, nama produk..."
                           aria-label="Cari produk"
                           class="w-full pl-9 pr-8 py-2 rounded-xl text-xs font-medium bg-slate-50 text-slate-900 border border-slate-200 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    <span class="absolute left-3 top-2.5 text-slate-400 text-xs">
                        <i class="fas fa-search"></i>
                    </span>
                    @if (!empty($search) || !empty($categoryId) || !empty($uomId))
                        <a href="{{ route('products.index') }}" class="absolute right-3 top-2 text-slate-400 hover:text-slate-700 text-xs" title="Reset Filter">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Table Responsive -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-3.5 rounded-l-xl">No</th>
                        <th class="py-3 px-3.5">SKU</th>
                        <th class="py-3 px-3.5">Nama Produk</th>
                        <th class="py-3 px-3.5">Kategori</th>
                        <th class="py-3 px-3.5 text-center">Satuan</th>
                        <th class="py-3 px-3.5 text-right">Stok</th>
                        <th class="py-3 px-3.5 text-right">HPP (Avg)</th>
                        <th class="py-3 px-3.5 text-right">Nilai Stok</th>
                        <th class="py-3 px-3.5 text-right">Min.</th>
                        <th class="py-3 px-3.5 text-center">Status</th>
                        <th class="py-3 px-3.5 text-center rounded-r-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $index => $product)
                        @php
                            $isLowStock = (float) $product->current_stock <= (float) $product->min_stock;
                            $inventoryValue = (float) $product->current_stock * (float) $product->cost_price;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3 px-3.5 text-xs font-semibold text-slate-400">
                                {{ $products->firstItem() + $index }}
                            </td>
                            <td class="py-3 px-3.5">
                                <span class="px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-slate-100 text-slate-700">
                                    {{ $product->sku }}
                                </span>
                            </td>
                            <td class="py-3 px-3.5 font-bold text-slate-900">
                                {{ $product->name }}
                            </td>
                            <td class="py-3 px-3.5">
                                <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-lime-50 text-lime-900 border border-lime-200/80">
                                    {{ $product->category?->name ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-3.5 text-center text-xs font-bold text-slate-600">
                                <span>{{ $product->uom?->code ?? '-' }}</span>
                                @if ($product->uom_conversions_count > 0)
                                    <span class="block mt-0.5 text-[10px] font-semibold text-lime-700" title="{{ $product->uomConversions->map(fn ($c) => '1 ' . ($c->uom?->code ?? '') . ' = ' . (float) $c->conversion_factor . ' ' . ($product->uom?->code ?? ''))->implode(', ') }}">
                                        +{{ $product->uom_conversions_count }} konversi
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3.5 text-right font-extrabold {{ $isLowStock ? 'text-rose-600' : 'text-slate-900' }}">
                                {{ number_format($product->current_stock, 2, ',', '.') }}
                            </td>
                            <td class="py-3 px-3.5 text-right text-xs font-semibold text-slate-500">
                                Rp {{ number_format($product->cost_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3.5 text-right font-extrabold text-slate-900">
                                Rp {{ number_format($inventoryValue, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3.5 text-right text-xs text-slate-400">
                                {{ number_format($product->min_stock, 2, ',', '.') }}
                            </td>
                            <td class="py-3 px-3.5 text-center">
                                @if ($isLowStock)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-800 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600 mr-1.5"></span>
                                        Menipis
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 mr-1.5"></span>
                                        Aman
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3.5 text-center">
                                <div class="inline-flex items-center space-x-1">
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="p-2 rounded-lg text-slate-600 hover:text-slate-950 hover:bg-slate-100 transition-colors" title="Edit produk" aria-label="Edit {{ $product->name }}">
                                        <i class="fas fa-pencil-alt text-xs"></i>
                                    </a>
                                    <button type="button"
                                            data-confirm-form="delete-form-{{ $product->id }}"
                                            data-confirm-title="Hapus Produk?"
                                            data-confirm-text="Yakin ingin menghapus &quot;{{ $product->name }}&quot;? Tindakan ini tidak dapat dibatalkan."
                                            data-confirm-button="Ya, Hapus"
                                            onclick="confirmDelete(this)"
                                            class="p-2 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors" title="Hapus produk" aria-label="Hapus {{ $product->name }}">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>

                                <form id="delete-form-{{ $product->id }}"
                                      action="{{ route('products.destroy', $product) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-12 text-center">
                                @if (!empty($search) || !empty($categoryId) || !empty($uomId))
                                    <p class="text-sm font-bold text-slate-700">Tidak ada produk yang cocok dengan kriteria pencarian.</p>
                                    <p class="text-xs text-slate-500 mt-1">Ubah kata kunci atau reset filter untuk menampilkan semua item.</p>
                                    <a href="{{ route('products.index') }}" class="inline-flex items-center mt-4 px-4 py-2 rounded-xl bg-slate-100 text-slate-800 text-xs font-bold hover:bg-slate-200">
                                        Reset Filter
                                    </a>
                                @else
                                    <p class="text-sm font-bold text-slate-700">Belum ada data produk di katalog.</p>
                                    <p class="text-xs text-slate-500 mt-1">Tambahkan pupuk, pestisida, atau bibit pertama untuk mulai mencatat stok.</p>
                                    <a href="{{ route('products.create') }}" class="inline-flex items-center mt-4 px-4 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800">
                                        Tambah Produk Pertama
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <span class="text-xs text-slate-500">
                Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk
            </span>
            <div>
                {{ $products->links() }}
            </div>
        </div>

    </div>

</div>
@endsection
