@extends('layouts.main')

@section('title', 'Transaksi Stok Masuk')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Transaksi Stok Masuk</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                Pencatatan penerimaan faktur pengadaan saprotan dari mitra supplier.
            </p>
        </div>
        <div>
            <a href="{{ route('stock-ins.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 transition-colors">
                <i class="fas fa-plus mr-2 text-lime-400"></i> Catat Stok Masuk
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 space-y-5">
        
        <!-- Filter & Search Toolbar -->
        <form action="{{ route('stock-ins.index') }}" method="GET">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Filter Supplier -->
                    <select name="supplier_id" onchange="this.form.submit()" aria-label="Filter berdasarkan supplier"
                            class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900">
                        <option value="">Semua Supplier</option>
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ ($supplierId ?? '') == $sup->id ? 'selected' : '' }}>
                                {{ $sup->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Filter Tanggal -->
                    <div class="flex items-center space-x-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                        <span class="text-slate-400 font-medium">Tgl:</span>
                        <input type="date" name="start_date" value="{{ $startDate ?? '' }}" aria-label="Tanggal mulai"
                               class="bg-transparent text-slate-800 font-semibold focus:outline-none text-xs">
                        <span class="text-slate-300">-</span>
                        <input type="date" name="end_date" value="{{ $endDate ?? '' }}" aria-label="Tanggal selesai"
                               class="bg-transparent text-slate-800 font-semibold focus:outline-none text-xs">
                        <button type="submit" aria-label="Terapkan filter tanggal" class="text-slate-600 hover:text-slate-950 p-1">
                            <i class="fas fa-check text-xs"></i>
                        </button>
                    </div>
                </div>

                <!-- Search Input -->
                <div class="relative w-full lg:w-72">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                           placeholder="Cari No Dok, supplier, produk..."
                           aria-label="Cari transaksi stok masuk"
                           class="w-full pl-9 pr-8 py-2 rounded-xl text-xs font-medium bg-slate-50 text-slate-900 border border-slate-200 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    <span class="absolute left-3 top-2.5 text-slate-400 text-xs">
                        <i class="fas fa-search"></i>
                    </span>
                    @if (!empty($search) || !empty($supplierId) || !empty($startDate) || !empty($endDate))
                        <a href="{{ route('stock-ins.index') }}" class="absolute right-3 top-2 text-slate-400 hover:text-slate-700 text-xs" title="Reset Filter">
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
                        <th class="py-3 px-3.5">No. Dokumen</th>
                        <th class="py-3 px-3.5 text-center">Tanggal</th>
                        <th class="py-3 px-3.5">Supplier</th>
                        <th class="py-3 px-3.5 text-center">Item</th>
                        <th class="py-3 px-3.5 text-right">Total Qty</th>
                        <th class="py-3 px-3.5 text-right">Total Nilai</th>
                        <th class="py-3 px-3.5">Petugas</th>
                        <th class="py-3 px-3.5 text-center rounded-r-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($stockIns as $index => $item)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3 px-3.5 text-xs font-semibold text-slate-400">
                                {{ $stockIns->firstItem() + $index }}
                            </td>
                            <td class="py-3 px-3.5 font-bold text-slate-900">
                                <a href="{{ route('stock-ins.show', $item) }}" class="hover:text-lime-700 transition-colors">
                                    {{ $item->doc_no }}
                                </a>
                            </td>
                            <td class="py-3 px-3.5 text-center text-xs font-semibold text-slate-500">
                                {{ $item->date ? $item->date->format('d/m/Y') : '-' }}
                            </td>
                            <td class="py-3 px-3.5">
                                <span class="font-bold text-slate-800">{{ $item->supplier?->name ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-3.5 text-center">
                                <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $item->details_count }} Barang
                                </span>
                            </td>
                            <td class="py-3 px-3.5 text-right font-extrabold text-emerald-700">
                                @php
                                    $qtyByUom = $item->details
                                        ->groupBy(fn ($d) => $d->uom?->code ?? $d->product?->uom?->code ?? '-')
                                        ->map(fn ($group) => $group->sum('qty'));
                                @endphp
                                <div class="space-y-0.5">
                                    @foreach ($qtyByUom->take(2) as $uomCode => $uomSum)
                                        <div>+{{ number_format($uomSum, 2, ',', '.') }} <span class="text-[11px] font-semibold text-emerald-600/80">{{ $uomCode }}</span></div>
                                    @endforeach
                                    @if ($qtyByUom->count() > 2)
                                        <div class="text-[10px] font-semibold text-slate-400">+{{ $qtyByUom->count() - 2 }} satuan lain</div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-3.5 text-right font-extrabold text-slate-900">
                                Rp {{ number_format($item->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3.5 text-xs text-slate-500">
                                {{ $item->user?->name ?? '-' }}
                            </td>
                            <td class="py-3 px-3.5 text-center">
                                <div class="inline-flex items-center space-x-1">
                                    <a href="{{ route('stock-ins.show', $item) }}"
                                       class="p-2 rounded-lg text-slate-600 hover:text-slate-950 hover:bg-slate-100 transition-colors" title="Lihat Faktur" aria-label="Lihat faktur {{ $item->doc_no }}">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <button type="button"
                                            data-confirm-form="delete-form-{{ $item->id }}"
                                            data-confirm-title="Batalkan Transaksi?"
                                            data-confirm-text="Yakin ingin membatalkan transaksi &quot;{{ $item->doc_no }}&quot;? Stok persediaan dan HPP produk akan disesuaikan kembali."
                                            data-confirm-button="Ya, Batalkan"
                                            data-cancel-button="Tutup"
                                            onclick="confirmDelete(this)"
                                            class="p-2 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors" title="Batalkan" aria-label="Batalkan transaksi {{ $item->doc_no }}">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>

                                <form id="delete-form-{{ $item->id }}"
                                      action="{{ route('stock-ins.destroy', $item) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center">
                                @if (!empty($search) || !empty($supplierId) || !empty($startDate) || !empty($endDate))
                                    <p class="text-sm font-bold text-slate-700">Tidak ada faktur stok masuk yang sesuai filter.</p>
                                    <p class="text-xs text-slate-500 mt-1">Ubah rentang tanggal atau reset filter untuk melihat semua transaksi.</p>
                                    <a href="{{ route('stock-ins.index') }}" class="inline-flex items-center mt-4 px-4 py-2 rounded-xl bg-slate-100 text-slate-800 text-xs font-bold hover:bg-slate-200">
                                        Reset Filter
                                    </a>
                                @else
                                    <p class="text-sm font-bold text-slate-700">Belum ada transaksi penerimaan stok masuk.</p>
                                    <p class="text-xs text-slate-500 mt-1">Catat faktur pembelian dari supplier untuk menambah stok dan memperbarui HPP.</p>
                                    <a href="{{ route('stock-ins.create') }}" class="inline-flex items-center mt-4 px-4 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800">
                                        Catat Stok Masuk Pertama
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
                Menampilkan {{ $stockIns->firstItem() ?? 0 }} - {{ $stockIns->lastItem() ?? 0 }} dari {{ $stockIns->total() }} transaksi
            </span>
            <div>
                {{ $stockIns->links() }}
            </div>
        </div>

    </div>

</div>
@endsection
