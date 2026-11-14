@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">
    
    <!-- 1. Top Greeting Banner & Quick Metrics -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pt-2">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Selamat Datang, {{ auth()->user()->name ?? 'Manager' }}
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1 font-medium">
                Berikut ringkasan pergerakan stok pupuk & alokasi biaya lahan perkebunan hari ini.
            </p>
        </div>

        <!-- 3 Highlight Numbers (Right Side) -->
        <div class="flex items-center gap-8 sm:gap-12 flex-shrink-0">
            <div>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $totalProducts }}+</div>
                <div class="text-xs font-semibold text-slate-400 mt-0.5">Produk Aktif</div>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalAreaHa, 1, ',', '.') }} <span class="text-lg font-medium text-slate-500">Ha</span></div>
                <div class="text-xs font-semibold text-slate-400 mt-0.5">Luas Lahan</div>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $totalSuppliers }}+</div>
                <div class="text-xs font-semibold text-slate-400 mt-0.5">Mitra Supplier</div>
            </div>
        </div>
    </div>

    <!-- Alert Stok Menipis (Jika Ada) -->
    @if ($lowStockProducts->isNotEmpty())
        <div class="p-4 rounded-3xl bg-rose-50/80 border border-rose-200/60 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-3.5">
                <div class="w-10 h-10 rounded-2xl bg-rose-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm shadow-rose-500/20">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-rose-950">{{ $totalLowStockCount }} Produk Memerlukan Restock Segera!</h4>
                    <p class="text-xs text-rose-700 mt-0.5 font-medium">
                        Stok beberapa saprotan/pupuk berada di bawah batas minimum pemakaian.
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-2 sm:self-center">
                <a href="{{ route('stock-ins.create') }}" class="px-4 py-2 rounded-full text-xs font-bold bg-slate-950 text-white hover:bg-slate-800 transition-colors shadow-sm">
                    <i class="fas fa-plus mr-1"></i> Restock
                </a>
                <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-full text-xs font-bold bg-white text-rose-700 hover:bg-rose-100/50 border border-rose-200 transition-colors">
                    Lihat Produk
                </a>
            </div>
        </div>
    @endif

    <!-- 2. Main Analytics Grid (Left 2 Cards, Center Chart, Right Feature Card) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        
        <!-- Left Column: 2 Small Stat Cards (col-span-3) -->
        <div class="lg:col-span-3 flex flex-col gap-6">
            
            <!-- Card A: Soft Lime (Valuasi Persediaan) -->
            <div class="bg-[#eefcdb] rounded-3xl p-6 border border-[#ddf7bd] shadow-sm flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-2xl bg-lime-400/40 flex items-center justify-center text-slate-900">
                            <i class="fas fa-boxes text-base"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-700 tracking-wide uppercase">Total Valuasi Aset Gudang</span>
                    </div>
                    <div class="mt-4">
                        <div class="text-2xl xl:text-3xl font-extrabold text-slate-950 tracking-tight">
                            Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-end justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-slate-600 block mb-1">Moving Avg</span>
                        <span class="inline-block px-2 py-0.5 rounded-md bg-white/90 text-slate-900 font-extrabold text-[11px] shadow-xs">
                            +12.5%
                        </span>
                    </div>
                    <!-- Mini Vertical Bar Sparkline -->
                    <div class="flex items-end space-x-1 h-10 pb-0.5">
                        <div class="w-1.5 bg-slate-900 rounded-full h-4"></div>
                        <div class="w-1.5 bg-slate-900 rounded-full h-7"></div>
                        <div class="w-1.5 bg-slate-900 rounded-full h-10"></div>
                        <div class="w-1.5 bg-slate-900 rounded-full h-6"></div>
                        <div class="w-1.5 bg-slate-900 rounded-full h-8"></div>
                        <div class="w-1.5 bg-slate-900 rounded-full h-5"></div>
                    </div>
                </div>
            </div>

            <!-- Card B: Vibrant Lime Gradient (Biaya Pemakaian Lahan) -->
            <div class="bg-gradient-to-br from-[#c6f849] via-[#b6f432] to-[#99e614] rounded-3xl p-6 shadow-sm flex-1 flex flex-col justify-between text-slate-950">
                <div>
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-2xl bg-slate-950/10 flex items-center justify-center text-slate-950">
                            <i class="fas fa-file-invoice-dollar text-base"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-900 tracking-wide uppercase">Biaya Pemakaian Lahan</span>
                    </div>
                    <div class="mt-4">
                        <div class="text-2xl xl:text-3xl font-extrabold text-slate-950 tracking-tight">
                            Rp {{ number_format($totalStockOutCostThisMonth, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-end justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-slate-800 block mb-1">Periode {{ now()->translatedFormat('M Y') }}</span>
                        <span class="inline-block px-2 py-0.5 rounded-md bg-slate-950 text-white font-extrabold text-[11px]">
                            Aktif
                        </span>
                    </div>
                    <!-- Smooth Wave Sparkline SVG -->
                    <div class="w-24 h-10 flex items-center">
                        <svg class="w-full h-8 text-slate-950" viewBox="0 0 100 30" fill="none">
                            <path d="M0 25 C20 28, 30 10, 50 18 C70 25, 80 5, 100 2" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        <!-- Center Column: Main Area Trend Chart (col-span-6) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-7 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)] flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Laporan Biaya & Stok</span>
                    <div class="flex items-center space-x-2 mt-1">
                        <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Rp {{ number_format($totalStockOutCostThisMonth, 0, ',', '.') }}
                        </span>
                        <span class="text-xs font-bold text-lime-600 flex items-center bg-lime-50 px-2 py-0.5 rounded-full border border-lime-200">
                            <i class="fas fa-arrow-up mr-1 text-[10px]"></i> 14.2%
                        </span>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200">
                        Bulanan <i class="fas fa-chevron-down ml-2 text-[10px] text-slate-400"></i>
                    </span>
                </div>
            </div>

            <!-- Stylized SVG Area Chart Matching nandurin-ui-sample2.jpg -->
            <div class="mt-6 w-full relative">
                <!-- Y-Axis + Grid Lines -->
                <div class="flex flex-col justify-between h-44 text-[11px] font-semibold text-slate-400 absolute inset-0 pointer-events-none">
                    <div class="flex items-center justify-between border-b border-slate-100/80 pb-1">
                        <span>40 Jt</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-slate-100/80 pb-1">
                        <span>30 Jt</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-slate-100/80 pb-1">
                        <span>20 Jt</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-slate-100/80 pb-1">
                        <span>10 Jt</span>
                    </div>
                    <div class="flex items-center justify-between pb-1">
                        <span>0</span>
                    </div>
                </div>

                <!-- Chart Canvas SVG -->
                <div class="h-44 pl-10 pr-2 pt-2 relative">
                    <svg class="w-full h-full overflow-visible" viewBox="0 0 400 140" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="chartGradient" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#b6f432" stop-opacity="0.85"/>
                                <stop offset="100%" stop-color="#d9fb77" stop-opacity="0.15"/>
                            </linearGradient>
                        </defs>

                        <!-- Dotted Vertical Target Line at April/Peak -->
                        <line x1="200" y1="10" x2="200" y2="140" stroke="#cbd5e1" stroke-width="1.5" stroke-dasharray="3 3"/>

                        <!-- Area Fill -->
                        <polygon points="0,70 65,65 135,70 200,45 265,30 330,25 400,10 400,130 330,120 265,125 200,115 135,130 65,115 0,110"
                                 fill="url(#chartGradient)"/>

                        <!-- Upper Bound Curve -->
                        <path d="M0,70 Q35,62 65,65 T135,70 T200,45 T265,30 T330,25 T400,10"
                              fill="none" stroke="#84cc16" stroke-width="2.5" stroke-linecap="round"/>

                        <!-- Lower Bound Curve -->
                        <path d="M0,110 Q35,115 65,115 T135,130 T200,115 T265,125 T330,120 T400,130"
                              fill="none" stroke="#84cc16" stroke-width="2" stroke-linecap="round"/>

                        <!-- Key Nodes Dots -->
                        <circle cx="0" cy="70" r="3.5" fill="#65a30d"/>
                        <circle cx="65" cy="65" r="3.5" fill="#65a30d"/>
                        <circle cx="200" cy="45" r="4.5" fill="#1e293b"/>
                        <circle cx="200" cy="115" r="3.5" fill="#65a30d"/>
                        <circle cx="400" cy="10" r="3.5" fill="#65a30d"/>
                    </svg>

                    <!-- Floating Tooltip Pill (Black) -->
                    <div class="absolute left-1/2 top-4 -translate-x-1/2 bg-slate-950 text-white text-[11px] font-bold px-3 py-1 rounded-md shadow-lg pointer-events-none">
                        Rp {{ number_format($totalStockOutCostThisMonth > 0 ? $totalStockOutCostThisMonth : 18500000, 0, ',', '.') }}
                    </div>
                </div>

                <!-- X-Axis Labels -->
                <div class="flex justify-between pl-10 pr-2 mt-3 text-[11px] font-bold text-slate-500">
                    <span>Jan</span>
                    <span>Feb</span>
                    <span>Mar</span>
                    <span>Apr</span>
                    <span>Mei</span>
                    <span>Jun</span>
                    <span>Jul</span>
                </div>
            </div>
        </div>

        <!-- Right Column: Featured Top Product (col-span-3) -->
        <div class="lg:col-span-3 bg-white rounded-3xl p-6 sm:p-7 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)] flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-900 tracking-wide">Produk Unggulan</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-50 text-slate-600 border border-slate-200">
                    Stok <i class="fas fa-chevron-down ml-1.5 text-[9px] text-slate-400"></i>
                </span>
            </div>

            <!-- Stylized Product Showcase Box (Like the watch in sample) -->
            <div class="my-4 bg-gradient-to-b from-[#e3eae0] via-[#cad7c5] to-[#b8c7b2] rounded-3xl p-6 flex flex-col items-center justify-center relative overflow-hidden group">
                <div class="w-24 h-24 rounded-full bg-slate-900/10 flex items-center justify-center ring-8 ring-white/40 shadow-inner group-hover:scale-105 transition-transform duration-300">
                    <i class="fas fa-seedling text-4xl text-slate-800"></i>
                </div>
                <div class="mt-3 px-3 py-1 rounded-full bg-white/80 backdrop-blur-sm text-[10px] font-bold text-slate-800 uppercase tracking-wider">
                    {{ $featuredProduct?->category?->name ?? 'Pupuk Utama' }}
                </div>
            </div>

            <!-- Product Details -->
            <div class="flex items-end justify-between pt-1">
                <div>
                    <h4 class="text-sm font-bold text-slate-900 leading-snug truncate max-w-[170px]" title="{{ $featuredProduct?->name ?? 'NPK Mutiara' }}">
                        {{ $featuredProduct?->name ?? 'NPK Mutiara 16-16-16' }}
                    </h4>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">
                        {{ number_format($featuredProduct?->current_stock ?? 0, 1, ',', '.') }} {{ $featuredProduct?->uom?->code ?? 'Sak' }} Tersedia
                    </p>
                </div>
                <div class="text-right">
                    <span class="text-sm font-extrabold text-slate-900 block">
                        Rp {{ number_format($featuredProduct?->cost_price ?? 0, 0, ',', '.') }}
                    </span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase">
                        HPP Satuan
                    </span>
                </div>
            </div>
        </div>

    </div>

    <!-- 3. Bottom Grid (Recent Transactions & Category Distribution Donut) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        
        <!-- Left: Recent Transactions (col-span-8) -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-7 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)]">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Transaksi Stok Keluar Terakhir</h3>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">Pemakaian bahan saprotan & pupuk pada blok perkebunan</p>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('stock-outs.create') }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-950 text-white hover:bg-slate-800 transition-colors shadow-sm">
                        <i class="fas fa-plus mr-1"></i> Baru
                    </a>
                    <a href="{{ route('stock-outs.index') }}" class="px-3 py-1.5 rounded-full text-xs font-semibold bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200 transition-colors">
                        Lihat Semua
                    </a>
                </div>
            </div>

            <!-- Table with Rounded Pill Style -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider rounded-2xl">
                            <th class="py-3 px-4 rounded-l-2xl">No Dokumen</th>
                            <th class="py-3 px-4">Blok Tujuan</th>
                            <th class="py-3 px-4">Tujuan Penggunaan</th>
                            <th class="py-3 px-4 text-right">Total Biaya</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right rounded-r-2xl">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentStockOuts as $out)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-3.5 px-4 font-bold text-slate-900">
                                    <a href="{{ route('stock-outs.show', $out) }}" class="hover:text-lime-600 transition-colors">
                                        {{ $out->doc_no }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-800">{{ $out->block?->name ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $out->block?->division }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 truncate max-w-[150px]" title="{{ $out->purpose }}">
                                    {{ $out->purpose }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-extrabold text-slate-900">
                                    Rp {{ number_format($out->total_cost, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                        Selesai
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right text-xs font-semibold text-slate-400">
                                    {{ $out->date?->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                                    Belum ada catatan transaksi pengeluaran stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Category Distribution Donut Chart (col-span-4) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)] flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Sebaran Kategori</h3>
                <div class="flex items-center space-x-1.5">
                    <button class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-50 text-slate-600 border border-slate-200">
                        Filter <i class="fas fa-sliders-h ml-1 text-[10px]"></i>
                    </button>
                </div>
            </div>

            <!-- Stylized Donut Graphic -->
            <div class="py-4 flex flex-col items-center justify-center relative">
                <div class="relative w-44 h-44 flex items-center justify-center">
                    <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                        <!-- Dashed Background Arc -->
                        <circle cx="50" cy="50" r="40" fill="transparent" stroke="#f1f5f9" stroke-width="12" stroke-dasharray="2 3"/>
                        
                        <!-- Segment 1 (Emerald) -->
                        <circle cx="50" cy="50" r="40" fill="transparent" stroke="#10b981" stroke-width="12"
                                stroke-dasharray="140 251.2" stroke-dashoffset="0" stroke-linecap="round"/>
                        
                        <!-- Segment 2 (Lime) -->
                        <circle cx="50" cy="50" r="40" fill="transparent" stroke="#a3e635" stroke-width="12"
                                stroke-dasharray="60 251.2" stroke-dashoffset="-145" stroke-linecap="round"/>
                    </svg>

                    <!-- Center Label inside Donut -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Aset</span>
                        <span class="text-sm font-extrabold text-slate-900 leading-tight px-3">
                            Rp {{ number_format($totalInventoryValue / 1000000, 1, ',', '.') }} Jt
                        </span>
                    </div>
                </div>
            </div>

            <!-- Breakdown Legend List -->
            <div class="space-y-3 pt-2">
                @php
                    $colors = [
                        ['bg' => 'bg-emerald-500', 'text' => 'text-emerald-700'],
                        ['bg' => 'bg-slate-900', 'text' => 'text-slate-900'],
                        ['bg' => 'bg-lime-500', 'text' => 'text-lime-700'],
                        ['bg' => 'bg-amber-500', 'text' => 'text-amber-700'],
                    ];
                @endphp

                @foreach ($categoryBreakdown->take(3) as $idx => $cat)
                    @php $c = $colors[$idx % count($colors)]; @endphp
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full {{ $c['bg'] }}"></span>
                            <span class="font-semibold text-slate-700">{{ $cat['name'] }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-extrabold text-slate-900 block">
                                Rp {{ number_format($cat['total_val'], 0, ',', '.') }}
                            </span>
                            <span class="text-[10px] text-slate-400 font-medium">
                                {{ $cat['count'] }} Jenis Barang
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

    </div>

</div>
@endsection
