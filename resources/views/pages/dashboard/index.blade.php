@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    
    <!-- 1. Top Greeting & Key Estate Figures -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pt-1">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Ringkasan Operasional, {{ auth()->user()->name ?? 'Admin' }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                Pantau nilai aset persediaan gudang dan serapan biaya pemakaian lahan perkebunan.
            </p>
        </div>

        <!-- 3 Real Summary Metrics -->
        <div class="flex items-center gap-8 sm:gap-10 flex-shrink-0 border-t md:border-t-0 pt-4 md:pt-0 border-slate-200/60">
            <div>
                <div class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalProducts) }}</div>
                <div class="text-[11px] font-semibold text-slate-500">Produk Terdaftar</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalAreaHa, 1, ',', '.') }} <span class="text-sm font-semibold text-slate-500">Ha</span></div>
                <div class="text-[11px] font-semibold text-slate-500">Luas {{ number_format($totalBlocks) }} Blok</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalSuppliers) }}</div>
                <div class="text-[11px] font-semibold text-slate-500">Mitra Supplier</div>
            </div>
        </div>
    </div>

    <!-- Alert Stok Menipis (Hanya tampil jika real ada stok <= min_stock) -->
    @if ($lowStockProducts->isNotEmpty())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-rose-600 text-white flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-sm"></i>
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold text-rose-950">{{ $totalLowStockCount }} Produk Berada di Batas Stok Minimum</h4>
                    <p class="text-xs text-rose-700 mt-0.5">
                        Segera lakukan pengadaan ulang agar operasional pemupukan blok tidak terhambat.
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-2 sm:self-center">
                <a href="{{ route('stock-ins.create') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-950 text-white hover:bg-slate-800 transition-colors">
                    Catat Restock
                </a>
                <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-white text-rose-800 hover:bg-rose-100 border border-rose-200 transition-colors">
                    Lihat Daftar
                </a>
            </div>
        </div>
    @endif

    <!-- 2. Main Financial & Trend Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        
        <!-- Left Column: 2 Primary Valuation Cards (col-span-3) -->
        <div class="lg:col-span-3 flex flex-col gap-5">
            
            <!-- Card A: Total Valuasi Aset Gudang -->
            <div class="bg-[#eefcdb] rounded-2xl p-6 border border-[#d6f5b8] flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-2.5">
                        <div class="w-9 h-9 rounded-xl bg-lime-400/50 flex items-center justify-center text-slate-900">
                            <i class="fas fa-boxes text-sm"></i>
                        </div>
                        <span class="text-[11px] font-bold text-slate-700 tracking-wide uppercase">Total Valuasi Aset Gudang</span>
                    </div>
                    <div class="mt-4">
                        <div class="text-2xl font-extrabold text-slate-950 tracking-tight">
                            Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-t border-lime-500/15 flex items-center justify-between text-[11px] font-semibold text-slate-700">
                    <span>Metode: Moving Average</span>
                    <span>{{ $totalProducts }} SKU</span>
                </div>
            </div>

            <!-- Card B: Biaya Pemakaian Lahan (Primary Accent) -->
            <div class="bg-lime-400 rounded-2xl p-6 text-slate-950 flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-2.5">
                        <div class="w-9 h-9 rounded-xl bg-slate-950/10 flex items-center justify-center text-slate-950">
                            <i class="fas fa-file-invoice-dollar text-sm"></i>
                        </div>
                        <span class="text-[11px] font-bold text-slate-900 tracking-wide uppercase">Biaya Pemakaian Lahan</span>
                    </div>
                    <div class="mt-4">
                        <div class="text-2xl font-extrabold text-slate-950 tracking-tight">
                            Rp {{ number_format($totalStockOutCostThisMonth, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-t border-slate-950/10 flex items-center justify-between text-[11px] font-bold">
                    <span>{{ now()->translatedFormat('F Y') }}</span>
                    @if ($stockOutCostDeltaPct !== null)
                        <span class="px-2 py-0.5 rounded-lg bg-slate-950 text-white">
                            {{ $stockOutCostDeltaPct >= 0 ? '+' : '' }}{{ number_format($stockOutCostDeltaPct, 1, ',', '.') }}% vs bln lalu
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-lg bg-slate-950/10 text-slate-900">
                            Pembelian: Rp {{ number_format($totalStockInAmountThisMonth / 1000000, 1, ',', '.') }} Jt
                        </span>
                    @endif
                </div>
            </div>

        </div>

        <!-- Center Column: Real 6-Month Stock-In vs Stock-Out Trend (col-span-6) -->
        @php
            $maxTrend = max(
                $monthlyTrends->max('stock_in') ?? 0,
                $monthlyTrends->max('stock_out') ?? 0,
                1
            );
            $hasTrendData = ($monthlyTrends->sum('stock_in') + $monthlyTrends->sum('stock_out')) > 0;
        @endphp
        <div class="lg:col-span-6 bg-white rounded-2xl p-6 border border-slate-200/80 flex flex-col justify-between"
             x-data="{ activeMonth: {{ $monthlyTrends->count() - 1 }} }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Pembelian Stok Masuk vs Serapan Biaya Lahan (6 Bulan)</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Klik atau arahkan kursor pada bulan untuk melihat nilai transaksi riil.</p>
                </div>
                <div class="flex items-center space-x-3 text-[11px] font-bold flex-shrink-0">
                    <span class="flex items-center text-slate-700">
                        <span class="w-2.5 h-2.5 rounded-sm bg-slate-900 mr-1.5"></span> Pembelian
                    </span>
                    <span class="flex items-center text-slate-700">
                        <span class="w-2.5 h-2.5 rounded-sm bg-lime-500 mr-1.5"></span> Serapan Lahan
                    </span>
                </div>
            </div>

            @if ($hasTrendData)
                <!-- Real Grouped Bar Chart -->
                <div class="mt-6 flex-1 flex flex-col justify-end">
                    <div class="grid grid-cols-6 gap-3 h-44 items-end pt-6 border-b border-slate-100 pb-2">
                        @foreach ($monthlyTrends as $idx => $m)
                            @php
                                $inH = round(($m['stock_in'] / $maxTrend) * 100);
                                $outH = round(($m['stock_out'] / $maxTrend) * 100);
                            @endphp
                            <div @mouseenter="activeMonth = {{ $idx }}" @click="activeMonth = {{ $idx }}"
                                 class="h-full flex flex-col justify-end items-center group cursor-pointer relative">
                                
                                <div class="w-full flex items-end justify-center space-x-1.5 h-full px-1">
                                    <!-- Bar Stok Masuk -->
                                    <div class="w-3 sm:w-4 bg-slate-900 rounded-t-md transition-all duration-200 group-hover:bg-slate-700"
                                         style="height: {{ max($inH, $m['stock_in'] > 0 ? 4 : 1) }}%;"
                                         title="Pembelian {{ $m['full_label'] }}: Rp {{ number_format($m['stock_in'], 0, ',', '.') }}">
                                    </div>
                                    <!-- Bar Serapan Lahan -->
                                    <div class="w-3 sm:w-4 bg-lime-400 rounded-t-md transition-all duration-200 group-hover:bg-lime-500"
                                         style="height: {{ max($outH, $m['stock_out'] > 0 ? 4 : 1) }}%;"
                                         title="Serapan {{ $m['full_label'] }}: Rp {{ number_format($m['stock_out'], 0, ',', '.') }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- X-Axis Labels -->
                    <div class="grid grid-cols-6 gap-3 mt-2 text-center">
                        @foreach ($monthlyTrends as $idx => $m)
                            <button type="button" @click="activeMonth = {{ $idx }}"
                                    :class="activeMonth === {{ $idx }} ? 'text-slate-950 font-extrabold' : 'text-slate-400 font-semibold'"
                                    class="text-[11px] hover:text-slate-900 transition-colors">
                                {{ $m['label'] }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Real Dynamic Detail Bar -->
                    <div class="mt-4 p-3 rounded-xl bg-slate-50 border border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                        @foreach ($monthlyTrends as $idx => $m)
                            <div x-show="activeMonth === {{ $idx }}" class="w-full flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold text-slate-900">{{ $m['full_label'] }}</span>
                                <div class="flex items-center space-x-4">
                                    <span class="text-slate-600">
                                        Masuk: <strong class="text-slate-900">Rp {{ number_format($m['stock_in'], 0, ',', '.') }}</strong>
                                    </span>
                                    <span class="text-slate-600">
                                        Serapan: <strong class="text-lime-700">Rp {{ number_format($m['stock_out'], 0, ',', '.') }}</strong>
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center py-10 text-center">
                    <p class="text-xs font-semibold text-slate-500">Belum ada transaksi stok masuk atau keluar pada 6 bulan terakhir.</p>
                    <a href="{{ route('stock-ins.create') }}" class="mt-3 px-4 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800">
                        Catat Transaksi Pertama
                    </a>
                </div>
            @endif
        </div>

        <!-- Right Column: Real Top Consumed / Highest Value Product (col-span-3) -->
        <div class="lg:col-span-3 bg-white rounded-2xl p-6 border border-slate-200/80 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-900">
                    {{ $featuredProductUsedCost > 0 ? 'Serapan Terbesar' : 'Aset Stok Terbesar' }}
                </span>
                @if ($featuredProduct)
                    <a href="{{ route('products.edit', $featuredProduct) }}" class="text-[11px] font-bold text-slate-500 hover:text-slate-900">
                        Edit Item
                    </a>
                @endif
            </div>

            @if ($featuredProduct)
                <div class="my-4 bg-slate-50 rounded-2xl p-5 border border-slate-100 flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 rounded-2xl bg-lime-400/30 text-slate-900 flex items-center justify-center mb-3">
                        <i class="fas fa-seedling text-2xl"></i>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white border border-slate-200 text-slate-700">
                        {{ $featuredProduct->category?->name ?? 'Kategori' }}
                    </span>
                    <h4 class="text-sm font-extrabold text-slate-900 mt-2.5 leading-snug">
                        {{ $featuredProduct->name }}
                    </h4>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Stok Gudang: <strong class="text-slate-800">{{ number_format($featuredProduct->current_stock, 1, ',', '.') }} {{ $featuredProduct->uom?->code }}</strong>
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <div>
                        <span class="text-[10px] font-semibold text-slate-400 block uppercase">HPP Satuan</span>
                        <span class="font-extrabold text-slate-900">Rp {{ number_format($featuredProduct->cost_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-right">
                        @if ($featuredProductUsedCost > 0)
                            <span class="text-[10px] font-semibold text-slate-400 block uppercase">Total Terserap</span>
                            <span class="font-extrabold text-lime-700">Rp {{ number_format($featuredProductUsedCost, 0, ',', '.') }}</span>
                        @else
                            <span class="text-[10px] font-semibold text-slate-400 block uppercase">Nilai di Gudang</span>
                            <span class="font-extrabold text-slate-900">Rp {{ number_format($featuredProduct->current_stock * $featuredProduct->cost_price, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center py-8 text-center">
                    <p class="text-xs text-slate-500 mb-3">Belum ada produk terdaftar.</p>
                    <a href="{{ route('products.create') }}" class="px-4 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold">
                        Tambah Produk
                    </a>
                </div>
            @endif
        </div>

    </div>

    <!-- 3. Bottom Grid (Recent Transactions & Real Category Distribution Donut) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        
        <!-- Left: Recent Stock-Out Transactions (col-span-8) -->
        <div class="lg:col-span-8 bg-white rounded-2xl p-6 border border-slate-200/80">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Alokasi Pemakaian Lahan Terakhir</h3>
                    <p class="text-xs text-slate-500 mt-0.5">5 dokumen pengeluaran barang terakhir beserta HPP serapan blok</p>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('stock-outs.create') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-950 text-white hover:bg-slate-800 transition-colors">
                        <i class="fas fa-plus mr-1 text-lime-400"></i> Catat Keluar
                    </a>
                    <a href="{{ route('stock-outs.index') }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
                        Semua
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-2.5 px-3 rounded-l-xl">No Dokumen</th>
                            <th class="py-2.5 px-3">Blok Tujuan</th>
                            <th class="py-2.5 px-3">Peruntukan</th>
                            <th class="py-2.5 px-3 text-right">Total HPP</th>
                            <th class="py-2.5 px-3 text-right rounded-r-xl">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentStockOuts as $out)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3 px-3 font-bold text-slate-900">
                                    <a href="{{ route('stock-outs.show', $out) }}" class="hover:text-lime-700 transition-colors">
                                        {{ $out->doc_no }}
                                    </a>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="font-semibold text-slate-800">{{ $out->block?->name ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $out->block?->division }}</div>
                                </td>
                                <td class="py-3 px-3 text-slate-600 text-xs truncate max-w-[160px]" title="{{ $out->purpose }}">
                                    {{ $out->purpose }}
                                </td>
                                <td class="py-3 px-3 text-right font-extrabold text-slate-900">
                                    Rp {{ number_format($out->total_cost, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-3 text-right text-xs font-medium text-slate-500">
                                    {{ $out->date?->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center">
                                    <p class="text-xs text-slate-500 mb-3">Belum ada catatan pengeluaran barang ke blok lahan.</p>
                                    <a href="{{ route('stock-outs.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold">
                                        Catat Stok Keluar Pertama
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Real Category Asset Distribution Donut (col-span-4) -->
        <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-slate-200/80 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Komposisi Nilai Aset per Kategori</h3>
                <p class="text-xs text-slate-500 mt-0.5">Proporsi nilai persediaan gudang saat ini</p>
            </div>

            @php
                // High-contrast accessible hex colors (3:1+ contrast between adjacent segments)
                $segmentColors = ['#0f172a', '#65a30d', '#059669', '#d97706'];
                $circumference = 251.2; // 2 * pi * 40
                $currentOffset = 0;
            @endphp

            <div class="py-5 flex items-center justify-center">
                <div class="relative w-40 h-40 flex items-center justify-center">
                    <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100" aria-label="Grafik komposisi nilai aset kategori">
                        <circle cx="50" cy="50" r="40" fill="transparent" stroke="#f1f5f9" stroke-width="12"/>
                        @if ($totalInventoryValue > 0)
                            @foreach ($categoryBreakdown as $idx => $cat)
                                @if ($cat['pct'] > 0)
                                    @php
                                        $strokeLen = ($cat['pct'] / 100) * $circumference;
                                        $colorHex = $segmentColors[$idx % count($segmentColors)];
                                    @endphp
                                    <circle cx="50" cy="50" r="40" fill="transparent"
                                            stroke="{{ $colorHex }}"
                                            stroke-width="12"
                                            stroke-dasharray="{{ number_format($strokeLen, 2, '.', '') }} {{ $circumference }}"
                                            stroke-dashoffset="-{{ number_format($currentOffset, 2, '.', '') }}"/>
                                    @php $currentOffset += $strokeLen; @endphp
                                @endif
                            @endforeach
                        @endif
                    </svg>

                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-3">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Total Aset</span>
                        <span class="text-sm font-extrabold text-slate-900 leading-tight">
                            Rp {{ number_format($totalInventoryValue / 1000000, 1, ',', '.') }} Jt
                        </span>
                    </div>
                </div>
            </div>

            <!-- Real Breakdown Legend List -->
            <div class="space-y-2.5 pt-2 border-t border-slate-100">
                @forelse ($categoryBreakdown as $idx => $cat)
                    @php $colorHex = $segmentColors[$idx % count($segmentColors)]; @endphp
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center space-x-2 min-w-0 pr-2">
                            <span class="w-2.5 h-2.5 rounded-sm flex-shrink-0" style="background-color: {{ $colorHex }};"></span>
                            <span class="font-semibold text-slate-700 truncate">{{ $cat['name'] }}</span>
                            <span class="text-[11px] font-bold text-slate-400">({{ $cat['pct'] }}%)</span>
                        </div>
                        <span class="font-extrabold text-slate-900 flex-shrink-0">
                            Rp {{ number_format($cat['total_val'], 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-2">Belum ada kategori dengan stok bernilai.</p>
                @endforelse
            </div>

        </div>

    </div>

</div>
@endsection
