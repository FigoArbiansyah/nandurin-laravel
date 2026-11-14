@extends('layouts.main')

@section('title', 'Kategori Produk')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kategori Produk & Saprotan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                Pengelompokan jenis pupuk, pestisida, benih, dan sarana produksi pertanian.
            </p>
        </div>
        <div>
            <a href="{{ route('product-categories.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-full bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shadow-sm transition-all hover:scale-[1.02]">
                <i class="fas fa-plus mr-2 text-lime-400"></i> Tambah Kategori
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)] space-y-6">
        
        <!-- Search Toolbar -->
        <form action="{{ route('product-categories.index') }}" method="GET" class="flex justify-end">
            <div class="relative w-full sm:w-72">
                <input type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Cari nama atau deskripsi..."
                       class="w-full pl-9 pr-8 py-2 rounded-full text-xs font-medium bg-slate-50 text-slate-900 border border-slate-200 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                <span class="absolute left-3.5 top-2.5 text-slate-400 text-xs">
                    <i class="fas fa-search"></i>
                </span>
                @if (!empty($search))
                    <a href="{{ route('product-categories.index') }}" class="absolute right-3 top-2 text-slate-400 hover:text-slate-600 text-xs" title="Reset">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Table Responsive -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider rounded-2xl">
                        <th class="py-3 px-4 rounded-l-2xl">No</th>
                        <th class="py-3 px-4">Nama Kategori</th>
                        <th class="py-3 px-4">Deskripsi</th>
                        <th class="py-3 px-4 text-center">Jumlah Produk</th>
                        <th class="py-3 px-4 text-center rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $index => $category)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4 text-xs font-semibold text-slate-400">
                                {{ $categories->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                <i class="fas fa-tag text-lime-600 mr-2"></i> {{ $category->name }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 text-xs">
                                {{ $category->description ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $category->products_count }} Produk
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center space-x-1.5">
                                    <a href="{{ route('product-categories.edit', $category) }}"
                                       class="p-2 rounded-xl text-slate-600 hover:text-slate-950 hover:bg-slate-100 transition-colors" title="Edit">
                                        <i class="fas fa-pencil-alt text-xs"></i>
                                    </a>
                                    <button type="button"
                                            onclick="deleteCategory({{ $category->id }}, '{{ addslashes($category->name) }}')"
                                            class="p-2 rounded-xl text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors" title="Hapus">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>

                                <form id="delete-form-{{ $category->id }}"
                                      action="{{ route('product-categories.destroy', $category) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 text-xs">
                                <i class="fas fa-tags text-3xl mb-2 text-slate-300 block"></i>
                                Belum ada data kategori produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <span class="text-xs text-slate-400">
                Menampilkan {{ $categories->firstItem() ?? 0 }} - {{ $categories->lastItem() ?? 0 }} dari {{ $categories->total() }} kategori
            </span>
            <div>
                {{ $categories->links() }}
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function deleteCategory(id, name) {
        Swal.fire({
            title: 'Hapus Kategori?',
            text: `Yakin ingin menghapus kategori "${name}"?`,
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
