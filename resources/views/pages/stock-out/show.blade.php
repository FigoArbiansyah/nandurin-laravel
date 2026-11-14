@extends('layouts.main')

@section('title', 'Bukti Pengeluaran Barang ' . $stockOut->doc_no)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Bukti Pengeluaran Barang (Alokasi Lahan)</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">Dokumen resmi serapan persediaan dan alokasi HPP ke blok perkebunan.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button onclick="window.print()"
                    class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
                <i class="fas fa-print mr-1.5"></i> Cetak Dokumen
            </button>
            <a href="{{ route('stock-outs.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-slate-950 text-white hover:bg-slate-800 transition-colors">
                <i class="fas fa-arrow-left mr-1.5"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Modern Voucher Card -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 space-y-8">
        
        <!-- Top Info Header -->
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-6 border-b border-slate-100">
            <div>
                <div class="flex items-center space-x-2.5">
                    <div class="w-9 h-9 rounded-xl bg-rose-500 text-white flex items-center justify-center font-bold">
                        <i class="fas fa-arrow-circle-up"></i>
                    </div>
                    <span class="text-lg font-extrabold text-slate-900 tracking-tight">Voucher Pengeluaran Gudang</span>
                </div>
                <div class="mt-2 text-xs font-mono font-bold text-slate-600">
                    No. Dokumen: <span class="text-slate-950 text-sm">{{ $stockOut->doc_no }}</span>
                </div>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Tanggal Keluar</span>
                <span class="text-sm font-bold text-slate-900">{{ $stockOut->date->format('d F Y') }}</span>
                <span class="text-xs text-slate-400 block mt-0.5">Dicatat: {{ $stockOut->created_at->format('H:i') }} WIB</span>
            </div>
        </div>

        <!-- Block & Purpose Metadata Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-6 rounded-2xl bg-slate-50 border border-slate-100">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Blok Lahan Penerima</span>
                <h4 class="text-sm font-bold text-slate-900">{{ $stockOut->block?->name ?? '-' }}</h4>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                    Divisi/Afdeling: <span class="font-semibold text-slate-800">{{ $stockOut->block?->division }}</span> &bull; 
                    Komoditas: <span class="font-semibold text-slate-800">{{ $stockOut->block?->crop_type }}</span>
                </p>
                <p class="text-xs text-slate-500 mt-0.5">Luas Blok: {{ number_format($stockOut->block?->area_ha, 2, ',', '.') }} Ha</p>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Tujuan & Petugas</span>
                <div class="mb-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-200/80 text-slate-800">
                        {{ $stockOut->purpose }}
                    </span>
                </div>
                <p class="text-xs text-slate-600">Petugas: <span class="font-bold text-slate-800">{{ $stockOut->user?->name ?? '-' }}</span> ({{ $stockOut->user?->email }})</p>
            </div>
        </div>

        @if ($stockOut->notes)
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/60 text-xs text-slate-700">
                <span class="font-bold block mb-0.5">Catatan Pemakaian:</span>
                <p>{{ $stockOut->notes }}</p>
            </div>
        @endif

        <!-- Items Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider rounded-xl">
                        <th class="py-3 px-3 rounded-l-xl">No</th>
                        <th class="py-3 px-3">SKU</th>
                        <th class="py-3 px-3">Produk</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3 text-right">Qty Keluar</th>
                        <th class="py-3 px-3 text-right">HPP Satuan</th>
                        <th class="py-3 px-3 text-right rounded-r-xl">Subtotal Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($stockOut->details as $i => $detail)
                        <tr>
                            <td class="py-3 px-3 text-xs text-slate-400 font-semibold">{{ $i + 1 }}</td>
                            <td class="py-3 px-3 font-mono text-xs font-bold text-slate-700">{{ $detail->product?->sku }}</td>
                            <td class="py-3 px-3 font-bold text-slate-900">{{ $detail->product?->name }}</td>
                            <td class="py-3 px-3 text-xs text-slate-500">{{ $detail->product?->category?->name ?? '-' }}</td>
                            <td class="py-3 px-3 text-right font-extrabold text-rose-600">
                                -{{ number_format($detail->qty, 2, ',', '.') }} {{ $detail->uom?->code ?? $detail->product?->uom?->code }}
                                @if ($detail->uom_id && $detail->product?->uom_id && $detail->uom_id !== $detail->product->uom_id)
                                    <span class="block text-[10px] font-semibold text-slate-400">
                                        (= {{ number_format($detail->base_qty, 2, ',', '.') }} {{ $detail->product?->uom?->code }})
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right text-xs font-semibold text-slate-600">
                                Rp {{ number_format($detail->unit_cost, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3 text-right font-extrabold text-slate-900">
                                Rp {{ number_format($detail->subtotal_cost, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total Summary Footer -->
        <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="text-xs text-slate-400">
                Alokasi: <span class="font-bold text-slate-700">{{ $stockOut->details->count() }} jenis saprotan</span> dikeluarkan
            </div>
            <div class="text-right">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Serapan Biaya Lahan</span>
                <span class="text-2xl font-extrabold text-rose-600">
                    Rp {{ number_format($stockOut->total_cost, 0, ',', '.') }}
                </span>
            </div>
        </div>

    </div>

</div>
@endsection
