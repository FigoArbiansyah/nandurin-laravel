<header x-data="{ mobileMenuOpen: false, masterDropdownOpen: false, notifDropdownOpen: false, profileDropdownOpen: false }"
        @keydown.escape.window="mobileMenuOpen = false; masterDropdownOpen = false; notifDropdownOpen = false; profileDropdownOpen = false"
        class="sticky top-0 z-40 w-full bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-18">
            
            <!-- Left: Brand / Logo -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-lime-400 flex items-center justify-center text-slate-950">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-lg font-extrabold tracking-tight text-slate-900">Nandurin</span>
                        <span class="hidden sm:block text-[10px] font-semibold text-slate-400 leading-none tracking-wide">Inventaris Perkebunan</span>
                    </div>
                </a>
            </div>

            <!-- Center: Desktop Pill Navigation -->
            <nav class="hidden md:flex items-center space-x-1 bg-slate-100/80 p-1 rounded-full border border-slate-200/60" aria-label="Navigasi Utama">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors {{ request()->routeIs('dashboard') ? 'bg-slate-950 text-white' : 'text-slate-600 hover:text-slate-950' }}">
                    Dashboard
                </a>

                <a href="{{ route('stock-ins.index') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors {{ request()->routeIs('stock-ins.*') ? 'bg-slate-950 text-white' : 'text-slate-600 hover:text-slate-950' }}">
                    Stok Masuk
                </a>

                <a href="{{ route('stock-outs.index') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors {{ request()->routeIs('stock-outs.*') ? 'bg-slate-950 text-white' : 'text-slate-600 hover:text-slate-950' }}">
                    Stok Keluar
                </a>

                <a href="{{ route('products.index') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors {{ request()->routeIs('products.*') ? 'bg-slate-950 text-white' : 'text-slate-600 hover:text-slate-950' }}">
                    Produk
                </a>

                <a href="{{ route('blocks.index') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors {{ request()->routeIs('blocks.*') ? 'bg-slate-950 text-white' : 'text-slate-600 hover:text-slate-950' }}">
                    Blok Lahan
                </a>

                <!-- Dropdown Master Data -->
                <div class="relative" @click.away="masterDropdownOpen = false">
                    <button @click="masterDropdownOpen = !masterDropdownOpen"
                            type="button"
                            :aria-expanded="masterDropdownOpen.toString()"
                            class="px-4 py-1.5 rounded-full text-xs font-bold inline-flex items-center transition-colors {{ request()->routeIs('product-categories.*', 'units-of-measure.*', 'suppliers.*') ? 'bg-slate-950 text-white' : 'text-slate-600 hover:text-slate-950' }}">
                        <span>Master Data</span>
                        <svg class="ml-1.5 w-3 h-3 transition-transform duration-150" :class="{ 'rotate-180': masterDropdownOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="masterDropdownOpen" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute left-0 mt-2 w-52 bg-white rounded-2xl shadow-lg border border-slate-200/80 p-1.5 z-50">
                        <a href="{{ route('product-categories.index') }}"
                           class="flex items-center px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ request()->routeIs('product-categories.*') ? 'bg-lime-50 text-lime-950 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fas fa-tags w-4 text-slate-400 mr-2.5"></i>
                            Kategori Produk
                        </a>
                        <a href="{{ route('units-of-measure.index') }}"
                           class="flex items-center px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ request()->routeIs('units-of-measure.*') ? 'bg-lime-50 text-lime-950 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fas fa-balance-scale w-4 text-slate-400 mr-2.5"></i>
                            Satuan (UOM)
                        </a>
                        <a href="{{ route('suppliers.index') }}"
                           class="flex items-center px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ request()->routeIs('suppliers.*') ? 'bg-lime-50 text-lime-950 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fas fa-truck-loading w-4 text-slate-400 mr-2.5"></i>
                            Mitra Supplier
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Right: Real Low-Stock Notifications & User Profile -->
            <div class="flex items-center space-x-2">
                <!-- Real Notifications Bell -->
                <div class="relative" @click.away="notifDropdownOpen = false">
                    <button @click="notifDropdownOpen = !notifDropdownOpen"
                            type="button"
                            :aria-expanded="notifDropdownOpen.toString()"
                            aria-label="Peringatan stok menipis"
                            class="relative p-2.5 rounded-xl text-slate-600 hover:text-slate-950 hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if (($navLowStockCount ?? 0) > 0)
                            <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-rose-600 ring-2 ring-white"></span>
                        @endif
                    </button>

                    <!-- Notification Dropdown -->
                    <div x-show="notifDropdownOpen" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-lg border border-slate-200/80 p-3 z-50">
                        <div class="flex items-center justify-between pb-2.5 mb-2 border-b border-slate-100">
                            <span class="text-xs font-bold text-slate-900">Peringatan Batas Stok</span>
                            @if (($navLowStockCount ?? 0) > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    {{ $navLowStockCount }} Produk Kritis
                                </span>
                            @endif
                        </div>

                        <div class="space-y-1.5 max-h-64 overflow-y-auto">
                            @forelse ($navLowStockProducts ?? [] as $lowItem)
                                <a href="{{ route('stock-ins.create') }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 transition-colors">
                                    <div class="min-w-0 pr-2">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ $lowItem->name }}</p>
                                        <p class="text-[11px] text-rose-600 font-semibold">
                                            Sisa: {{ number_format($lowItem->current_stock, 2, ',', '.') }} {{ $lowItem->uom?->code }}
                                            <span class="text-slate-400 font-normal">(Min: {{ number_format($lowItem->min_stock, 0) }})</span>
                                        </p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-bold flex-shrink-0">
                                        Restock
                                    </span>
                                </a>
                            @empty
                                <div class="py-4 text-center text-xs text-slate-500">
                                    Seluruh stok aman di atas batas minimum.
                                </div>
                            @endforelse
                        </div>

                        @if (($navLowStockCount ?? 0) > 0)
                            <div class="pt-2 mt-2 border-t border-slate-100 text-center">
                                <a href="{{ route('products.index') }}" class="text-[11px] font-bold text-slate-600 hover:text-slate-950">
                                    Lihat semua daftar produk
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="relative" @click.away="profileDropdownOpen = false">
                    <button @click="profileDropdownOpen = !profileDropdownOpen"
                            type="button"
                            :aria-expanded="profileDropdownOpen.toString()"
                            aria-label="Menu akun pengguna"
                            class="flex items-center space-x-2.5 p-1 rounded-xl hover:bg-slate-100 transition-colors focus:outline-none">
                        <div class="w-9 h-9 rounded-xl bg-slate-900 text-white font-bold flex items-center justify-center text-xs">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="hidden lg:block text-left pr-1">
                            <span class="block text-xs font-bold text-slate-900 leading-tight">{{ auth()->user()->name ?? 'User' }}</span>
                            <span class="block text-[11px] font-medium text-slate-500 capitalize">{{ auth()->user()->role ?? 'Admin' }}</span>
                        </div>
                    </button>

                    <div x-show="profileDropdownOpen" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-lg border border-slate-200/80 p-1.5 z-50">
                        <div class="px-3 py-2.5 border-b border-slate-100 mb-1">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Akun Aktif</p>
                            <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->email ?? '-' }}</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <button type="button" @click="profileDropdownOpen = false; confirmLogout($event)" class="w-full text-left flex items-center px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition-colors">
                                <i class="fas fa-sign-out-alt w-4 mr-2.5"></i>
                                Keluar Aplikasi
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-label="Buka menu navigasi"
                        class="md:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Overlay / List -->
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden py-3 border-t border-slate-100 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('dashboard') ? 'bg-slate-950 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Dashboard</a>
            <a href="{{ route('stock-ins.index') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('stock-ins.*') ? 'bg-slate-950 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Stok Masuk</a>
            <a href="{{ route('stock-outs.index') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('stock-outs.*') ? 'bg-slate-950 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Stok Keluar</a>
            <a href="{{ route('products.index') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('products.*') ? 'bg-slate-950 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Produk</a>
            <a href="{{ route('blocks.index') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('blocks.*') ? 'bg-slate-950 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Blok Lahan</a>
            <div class="pt-2 mt-2 border-t border-slate-100">
                <span class="px-3.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Master Data</span>
                <a href="{{ route('product-categories.index') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100">Kategori Produk</a>
                <a href="{{ route('units-of-measure.index') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100">Satuan (UOM)</a>
                <a href="{{ route('suppliers.index') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100">Mitra Supplier</a>
            </div>
        </div>
    </div>
</header>
