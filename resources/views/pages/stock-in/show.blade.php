@extends('layouts.main')

@section('title', 'Detail Faktur Penerimaan ' . $stockIn->doc_no)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Faktur Penerimaan Barang</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">Dokumen penerimaan resmi persediaan gudang dari supplier.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button onclick="window.print()"
                    class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
                <i class="fas fa-print mr-1.5"></i> Cetak Dokumen
            </button>
            <a href="{{ route('stock-ins.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-slate-950 text-white hover:bg-slate-800 transition-colors">
                <i class="fas fa-arrow-left mr-1.5"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Modern Invoice Card -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 space-y-8">
        
        <!-- Top Info Header -->
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-6 border-b border-slate-100">
            <div>
                <div class="flex items-center space-x-2.5">
                    <div class="w-9 h-9 rounded-xl bg-lime-500 text-slate-950 flex items-center justify-center font-bold">
                        <i class="fas fa-arrow-circle-down"></i>
                    </div>
                    <span class="text-lg font-extrabold text-slate-900 tracking-tight">Bukti Penerimaan Barang</span>
                </div>
                <div class="mt-2 text-xs font-mono font-bold text-slate-600">
                    No. Dokumen: <span class="text-slate-950 text-sm">{{ $stockIn->doc_no }}</span>
                </div>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Tanggal Masuk</span>
                <span class="text-sm font-bold text-slate-900">{{ $stockIn->date->format('d F Y') }}</span>
                <span class="text-xs text-slate-400 block mt-0.5">Dicatat: {{ $stockIn->created_at->format('H:i') }} WIB</span>
            </div>
        </div>

        <!-- Supplier & Receiver Metadata Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-6 rounded-2xl bg-slate-50 border border-slate-100">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Mitra Supplier</span>
                <h4 class="text-sm font-bold text-slate-900">{{ $stockIn->supplier?->name ?? '-' }}</h4>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $stockIn->supplier?->address ?? 'Alamat tidak terdata' }}</p>
                <p class="text-xs text-slate-500 mt-0.5"><i class="fas fa-phone-alt text-[10px] mr-1"></i> {{ $stockIn->supplier?->phone ?? '-' }}</p>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Penerima Gudang</span>
                <h4 class="text-sm font-bold text-slate-900">{{ $stockIn->user?->name ?? '-' }}</h4>
                <p class="text-xs text-slate-600 mt-1">{{ $stockIn->user?->email }}</p>
                <div class="mt-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                        Status Terverifikasi
                    </span>
                </div>
            </div>
        </div>

        @if ($stockIn->notes)
            <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/60 text-xs text-amber-900">
                <span class="font-bold block mb-0.5">Catatan Faktur:</span>
                <p class="text-amber-800">{{ $stockIn->notes }}</p>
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
                        <th class="py-3 px-3 text-right">Kuantitas</th>
                        <th class="py-3 px-3 text-right">Harga Beli</th>
                        <th class="py-3 px-3 text-right">Subtotal</th>
                        <th class="py-3 px-3 text-right rounded-r-xl">Kedaluwarsa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($stockIn->details as $i => $detail)
                        <tr>
                            <td class="py-3 px-3 text-xs text-slate-400 font-semibold">{{ $i + 1 }}</td>
                            <td class="py-3 px-3 font-mono text-xs font-bold text-slate-700">{{ $detail->product?->sku }}</td>
                            <td class="py-3 px-3 font-bold text-slate-900">{{ $detail->product?->name }}</td>
                            <td class="py-3 px-3 text-xs text-slate-500">{{ $detail->product?->category?->name ?? '-' }}</td>
                            <td class="py-3 px-3 text-right font-extrabold text-emerald-600">
                                +{{ number_format($detail->qty, 2, ',', '.') }} {{ $detail->uom?->code ?? $detail->product?->uom?->code }}
                                @if ($detail->uom_id && $detail->product?->uom_id && $detail->uom_id !== $detail->product->uom_id)
                                    <span class="block text-[10px] font-semibold text-slate-400">
                                        (= {{ number_format($detail->base_qty, 2, ',', '.') }} {{ $detail->product?->uom?->code }})
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right text-xs font-semibold text-slate-600">
                                Rp {{ number_format($detail->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3 text-right font-extrabold text-slate-900">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3 text-right text-xs text-slate-400">
                                {{ $detail->expiry_date ? $detail->expiry_date->format('d/m/Y') : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total Summary Footer -->
        <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="text-xs text-slate-400">
                Total Item: <span class="font-bold text-slate-700">{{ $stockIn->details->count() }} jenis barang</span>
            </div>
            <div class="text-right">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Nilai Faktur</span>
                <span class="text-2xl font-extrabold text-slate-950">
                    Rp {{ number_format($stockIn->total_amount, 0, ',', '.') }}
                </span>
            </div>
        </div>

    </div>

</div>
@endsection
