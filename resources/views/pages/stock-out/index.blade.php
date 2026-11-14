@extends('layouts.main')

@section('title', 'Transaksi Stok Keluar')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Transaksi Stok Keluar (Pemakaian Lahan)</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                Pencatatan alokasi saprotan, pupuk, dan serapan HPP per blok perkebunan.
            </p>
        </div>
        <div>
            <a href="{{ route('stock-outs.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-full bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shadow-sm transition-all hover:scale-[1.02]">
                <i class="fas fa-plus mr-2 text-lime-400"></i> Catat Stok Keluar
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)] space-y-6">
        
        <!-- Filter & Search Toolbar -->
        <form action="{{ route('stock-outs.index') }}" method="GET">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Filter Blok -->
                    <select name="block_id" onchange="this.form.submit()"
                            class="px-4 py-2 rounded-full text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-900">
                        <option value="">Semua Blok Lahan</option>
                        @foreach ($blocks as $blk)
                            <option value="{{ $blk->id }}" {{ ($blockId ?? '') == $blk->id ? 'selected' : '' }}>
                                {{ $blk->name }} ({{ $blk->division }})
                            </option>
                        @endforeach
                    </select>

                    <!-- Filter Tanggal -->
                    <div class="flex items-center space-x-1.5 bg-slate-50 px-3 py-1 rounded-full border border-slate-200 text-xs">
                        <span class="text-slate-400 font-medium">Tgl:</span>
                        <input type="date" name="start_date" value="{{ $startDate ?? '' }}"
                               class="bg-transparent text-slate-800 font-semibold focus:outline-none text-xs">
                        <span class="text-slate-300">-</span>
                        <input type="date" name="end_date" value="{{ $endDate ?? '' }}"
                               class="bg-transparent text-slate-800 font-semibold focus:outline-none text-xs">
                        <button type="submit" class="text-slate-500 hover:text-slate-900 p-1">
                            <i class="fas fa-check text-xs"></i>
                        </button>
                    </div>
                </div>

                <!-- Search Input -->
                <div class="relative w-full lg:w-72">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                           placeholder="Cari No Dok, blok, tujuan..."
                           class="w-full pl-9 pr-8 py-2 rounded-full text-xs font-medium bg-slate-50 text-slate-900 border border-slate-200 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                    <span class="absolute left-3.5 top-2.5 text-slate-400 text-xs">
                        <i class="fas fa-search"></i>
                    </span>
                    @if (!empty($search) || !empty($blockId) || !empty($startDate) || !empty($endDate))
                        <a href="{{ route('stock-outs.index') }}" class="absolute right-3 top-2 text-slate-400 hover:text-slate-600 text-xs" title="Reset">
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
                        <th class="py-3 px-4">No. Dokumen</th>
                        <th class="py-3 px-4 text-center">Tanggal</th>
                        <th class="py-3 px-4">Blok Tujuan</th>
                        <th class="py-3 px-4">Tujuan Penggunaan</th>
                        <th class="py-3 px-4 text-center">Item</th>
                        <th class="py-3 px-4 text-right">Total Qty</th>
                        <th class="py-3 px-4 text-right">Total Biaya (HPP)</th>
                        <th class="py-3 px-4">Petugas</th>
                        <th class="py-3 px-4 text-center rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($stockOuts as $index => $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4 text-xs font-semibold text-slate-400">
                                {{ $stockOuts->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                <a href="{{ route('stock-outs.show', $item) }}" class="hover:text-lime-600 transition-colors">
                                    {{ $item->doc_no }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 text-center text-xs font-semibold text-slate-500">
                                {{ $item->date ? $item->date->format('d/m/Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $item->block?->name ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $item->block?->division }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $item->purpose }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $item->details_count }} Barang
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-extrabold text-rose-600">
                                -{{ number_format($item->details->sum('qty'), 2, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-extrabold text-slate-900">
                                Rp {{ number_format($item->total_cost, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500">
                                <i class="fas fa-user-circle text-slate-400 mr-1"></i> {{ $item->user?->name ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center space-x-1.5">
                                    <a href="{{ route('stock-outs.show', $item) }}"
                                       class="p-2 rounded-xl text-slate-600 hover:text-slate-950 hover:bg-slate-100 transition-colors" title="Lihat Voucher">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <button type="button"
                                            onclick="deleteStockOut({{ $item->id }}, '{{ addslashes($item->doc_no) }}')"
                                            class="p-2 rounded-xl text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors" title="Batalkan">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>

                                <form id="delete-form-{{ $item->id }}"
                                      action="{{ route('stock-outs.destroy', $item) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-12 text-center text-slate-400 text-xs">
                                <i class="fas fa-inbox text-3xl mb-2 text-slate-300 block"></i>
                                Belum ada transaksi pengeluaran stok pemakaian lahan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <span class="text-xs text-slate-400">
                Menampilkan {{ $stockOuts->firstItem() ?? 0 }} - {{ $stockOuts->lastItem() ?? 0 }} dari {{ $stockOuts->total() }} transaksi
            </span>
            <div>
                {{ $stockOuts->links() }}
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function deleteStockOut(id, docNo) {
        Swal.fire({
            title: 'Batalkan Pengeluaran Stok?',
            text: `Yakin ingin membatalkan transaksi "${docNo}"? Stok barang akan dikembalikan ke gudang.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Tutup',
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
