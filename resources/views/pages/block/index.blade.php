@extends('layouts.main')

@section('title', 'Data Blok Lahan')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Blok Lahan &amp; Afdeling</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                Kelola pembagian blok kebun, divisi afdeling, luas area, dan komoditas tanaman.
            </p>
        </div>
        <div>
            <a href="{{ route('blocks.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 transition-colors">
                <i class="fas fa-plus mr-2 text-lime-400"></i> Tambah Blok Baru
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 space-y-5">
        
        <!-- Search Toolbar -->
        <form action="{{ route('blocks.index') }}" method="GET" class="flex justify-end">
            <div class="relative w-full sm:w-72">
                <input type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Cari blok, afdeling, tanaman..."
                       aria-label="Cari blok lahan"
                       class="w-full pl-9 pr-8 py-2 rounded-xl text-xs font-medium bg-slate-50 text-slate-900 border border-slate-200 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                <span class="absolute left-3 top-2.5 text-slate-400 text-xs">
                    <i class="fas fa-search"></i>
                </span>
                @if (!empty($search))
                    <a href="{{ route('blocks.index') }}" class="absolute right-3 top-2 text-slate-400 hover:text-slate-700 text-xs" title="Reset Filter">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Table Responsive -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-3.5 rounded-l-xl">No</th>
                        <th class="py-3 px-3.5">Nama Blok</th>
                        <th class="py-3 px-3.5">Afdeling / Divisi</th>
                        <th class="py-3 px-3.5 text-right">Luas Area</th>
                        <th class="py-3 px-3.5">Jenis Tanaman</th>
                        <th class="py-3 px-3.5 text-center rounded-r-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($blocks as $index => $block)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3 px-3.5 text-xs font-semibold text-slate-400">
                                {{ $blocks->firstItem() + $index }}
                            </td>
                            <td class="py-3 px-3.5 font-bold text-slate-900">
                                {{ $block->name }}
                            </td>
                            <td class="py-3 px-3.5 text-slate-600 font-medium">
                                {{ $block->division }}
                            </td>
                            <td class="py-3 px-3.5 text-right font-extrabold text-slate-900">
                                {{ number_format($block->area_ha, 2, ',', '.') }} <span class="text-xs font-semibold text-slate-400">Ha</span>
                            </td>
                            <td class="py-3 px-3.5">
                                <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-lime-50 text-lime-900 border border-lime-200/80">
                                    {{ $block->crop_type }}
                                </span>
                            </td>
                            <td class="py-3 px-3.5 text-center">
                                <div class="inline-flex items-center space-x-1">
                                    <a href="{{ route('blocks.edit', $block) }}"
                                       class="p-2 rounded-lg text-slate-600 hover:text-slate-950 hover:bg-slate-100 transition-colors" title="Edit" aria-label="Edit {{ $block->name }}">
                                        <i class="fas fa-pencil-alt text-xs"></i>
                                    </a>
                                    <button type="button"
                                            onclick="deleteBlock({{ $block->id }}, '{{ addslashes($block->name) }}')"
                                            class="p-2 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors" title="Hapus" aria-label="Hapus {{ $block->name }}">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>

                                <form id="delete-form-{{ $block->id }}"
                                      action="{{ route('blocks.destroy', $block) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                @if (!empty($search))
                                    <p class="text-sm font-bold text-slate-700">Tidak ada blok lahan yang cocok dengan "{{ $search }}".</p>
                                    <a href="{{ route('blocks.index') }}" class="inline-flex items-center mt-4 px-4 py-2 rounded-xl bg-slate-100 text-slate-800 text-xs font-bold hover:bg-slate-200">
                                        Reset Pencarian
                                    </a>
                                @else
                                    <p class="text-sm font-bold text-slate-700">Belum ada data blok lahan perkebunan.</p>
                                    <p class="text-xs text-slate-500 mt-1">Tambahkan blok lahan agar pengeluaran stok dapat dialokasikan per area.</p>
                                    <a href="{{ route('blocks.create') }}" class="inline-flex items-center mt-4 px-4 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800">
                                        Tambah Blok Pertama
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
                Menampilkan {{ $blocks->firstItem() ?? 0 }} - {{ $blocks->lastItem() ?? 0 }} dari {{ $blocks->total() }} blok
            </span>
            <div>
                {{ $blocks->links() }}
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function deleteBlock(id, name) {
        Swal.fire({
            title: 'Hapus Blok Lahan?',
            text: `Yakin ingin menghapus blok "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl border border-slate-200 shadow-2xl p-6',
                confirmButton: 'rounded-xl px-5 py-2.5 font-bold',
                cancelButton: 'rounded-xl px-5 py-2.5 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endpush
