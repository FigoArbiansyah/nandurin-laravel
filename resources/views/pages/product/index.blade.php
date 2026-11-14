@extends('layouts.main')

@section('title', 'Data Produk')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Katalog Produk & Saprotan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                Kelola master pupuk, pestisida, benih, dan sarana produksi perkebunan.
            </p>
        </div>
        <div>
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-full bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shadow-sm transition-all hover:scale-[1.02]">
                <i class="fas fa-plus mr-2 text-lime-400"></i> Tambah Produk Baru
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)] space-y-6">
        
        <!-- Filter & Search Toolbar -->
        <form action="{{ route('products.index') }}" method="GET">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Filter Kategori -->
                    <select name="category_id" onchange="this.form.submit()"
                            class="px-4 py-2 rounded-full text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-900">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ ($categoryId ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Filter Satuan -->
                    <select name="uom_id" onchange="this.form.submit()"
                            class="px-4 py-2 rounded-full text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-900">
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
                           class="w-full pl-9 pr-8 py-2 rounded-full text-xs font-medium bg-slate-50 text-slate-900 border border-slate-200 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                    <span class="absolute left-3.5 top-2.5 text-slate-400 text-xs">
                        <i class="fas fa-search"></i>
                    </span>
                    @if (!empty($search) || !empty($categoryId) || !empty($uomId))
                        <a href="{{ route('products.index') }}" class="absolute right-3 top-2 text-slate-400 hover:text-slate-600 text-xs" title="Reset">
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
                    <tr class="bg-slate-50/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider rounded-2xl">
                        <th class="py-3 px-4 rounded-l-2xl">No</th>
                        <th class="py-3 px-4">SKU</th>
                        <th class="py-3 px-4">Nama Produk</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-center">Satuan</th>
                        <th class="py-3 px-4 text-right">Stok</th>
                        <th class="py-3 px-4 text-right">HPP (Avg)</th>
                        <th class="py-3 px-4 text-right">Nilai Stok</th>
                        <th class="py-3 px-4 text-right">Min.</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $index => $product)
                        @php
                            $isLowStock = (float) $product->current_stock <= (float) $product->min_stock;
                            $inventoryValue = (float) $product->current_stock * (float) $product->cost_price;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4 text-xs font-semibold text-slate-400">
                                {{ $products->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-mono font-bold bg-slate-100 text-slate-700">
                                    {{ $product->sku }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                {{ $product->name }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-lime-50 text-lime-800 border border-lime-200">
                                    {{ $product->category?->name ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center text-xs font-bold text-slate-600">
                                {{ $product->uom?->code ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-extrabold {{ $isLowStock ? 'text-rose-600' : 'text-slate-900' }}">
                                {{ number_format($product->current_stock, 2, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right text-xs font-semibold text-slate-500">
                                Rp {{ number_format($product->cost_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-extrabold text-slate-900">
                                Rp {{ number_format($inventoryValue, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right text-xs text-slate-400">
                                {{ number_format($product->min_stock, 2, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if ($isLowStock)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5 animate-pulse"></span>
                                        Menipis
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                        Aman
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center space-x-1.5">
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="p-2 rounded-xl text-slate-600 hover:text-slate-950 hover:bg-slate-100 transition-colors" title="Edit">
                                        <i class="fas fa-pencil-alt text-xs"></i>
                                    </a>
                                    <button type="button"
                                            onclick="deleteProduct({{ $product->id }}, '{{ addslashes($product->name) }}')"
                                            class="p-2 rounded-xl text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors" title="Hapus">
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
                            <td colspan="11" class="py-12 text-center text-slate-400 text-xs">
                                <i class="fas fa-box-open text-3xl mb-2 text-slate-300 block"></i>
                                Belum ada data produk yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <span class="text-xs text-slate-400">
                Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk
            </span>
            <div>
                {{ $products->links() }}
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function deleteProduct(id, name) {
        Swal.fire({
            title: 'Hapus Produk?',
            text: `Yakin ingin menghapus "${name}"? Tindakan ini tidak dapat dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-3xl border border-slate-100 shadow-2xl p-6',
                confirmButton: 'rounded-full px-5 py-2.5 font-bold',
                cancelButton: 'rounded-full px-5 py-2.5 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endpush
