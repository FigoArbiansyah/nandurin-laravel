<header x-data="{ mobileMenuOpen: false, masterDropdownOpen: false, profileDropdownOpen: false }" class="sticky top-0 z-40 w-full bg-white/90 backdrop-blur-md border-b border-slate-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.03)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <!-- Left: Brand / Logo -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-lime-500 to-lime-300 flex items-center justify-center shadow-sm shadow-lime-500/20 group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight text-slate-900 group-hover:text-lime-600 transition-colors">Nandurin</span>
                        <span class="hidden sm:inline-block text-[11px] font-semibold text-slate-400 block -mt-1 tracking-wider uppercase">Estate Inventory</span>
                    </div>
                </a>
            </div>

            <!-- Center: Desktop Pill Navigation -->
            <nav class="hidden md:flex items-center space-x-1.5 bg-slate-50/80 p-1.5 rounded-full border border-slate-100">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-slate-950 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50' }}">
                    Dashboard
                </a>

                <!-- Stok Masuk -->
                <a href="{{ route('stock-ins.index') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('stock-ins.*') ? 'bg-slate-950 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50' }}">
                    Stok Masuk
                </a>

                <!-- Stok Keluar -->
                <a href="{{ route('stock-outs.index') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('stock-outs.*') ? 'bg-slate-950 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50' }}">
                    Stok Keluar
                </a>

                <!-- Produk -->
                <a href="{{ route('products.index') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('products.*') ? 'bg-slate-950 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50' }}">
                    Produk
                </a>

                <!-- Blok Lahan -->
                <a href="{{ route('blocks.index') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('blocks.*') ? 'bg-slate-950 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50' }}">
                    Blok Lahan
                </a>

                <!-- Dropdown Master Data -->
                <div class="relative" @click.away="masterDropdownOpen = false">
                    <button @click="masterDropdownOpen = !masterDropdownOpen"
                            type="button"
                            class="px-4 py-2 rounded-full text-sm font-semibold inline-flex items-center transition-all duration-200 {{ request()->routeIs('product-categories.*', 'units-of-measure.*', 'suppliers.*') ? 'bg-slate-950 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50' }}">
                        <span>Master Data</span>
                        <svg class="ml-1.5 w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': masterDropdownOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="masterDropdownOpen"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                         class="absolute left-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50">
                        <a href="{{ route('product-categories.index') }}"
                           class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('product-categories.*') ? 'bg-lime-50 text-lime-900 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fas fa-tags fa-sm w-5 text-slate-400 mr-2.5"></i>
                            Kategori Produk
                        </a>
                        <a href="{{ route('units-of-measure.index') }}"
                           class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('units-of-measure.*') ? 'bg-lime-50 text-lime-900 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fas fa-balance-scale fa-sm w-5 text-slate-400 mr-2.5"></i>
                            Satuan (UOM)
                        </a>
                        <a href="{{ route('suppliers.index') }}"
                           class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('suppliers.*') ? 'bg-lime-50 text-lime-900 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fas fa-truck-loading fa-sm w-5 text-slate-400 mr-2.5"></i>
                            Mitra Supplier
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Right: Notifications & User Profile -->
            <div class="flex items-center space-x-3">
                <!-- Notifications Bell -->
                <button type="button" class="relative p-2.5 rounded-full text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors" title="Notifikasi">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <!-- Notification dot -->
                    <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                </button>

                <!-- Profile Dropdown -->
                <div class="relative" @click.away="profileDropdownOpen = false">
                    <button @click="profileDropdownOpen = !profileDropdownOpen"
                            type="button"
                            class="flex items-center space-x-3 p-1 rounded-full hover:bg-slate-100/80 transition-colors focus:outline-none">
                        <div class="w-10 h-10 rounded-full bg-slate-900 text-white font-bold flex items-center justify-center text-sm ring-2 ring-slate-100">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="hidden lg:block text-left pr-2">
                            <span class="block text-sm font-semibold text-slate-900 leading-tight">{{ auth()->user()->name ?? 'User' }}</span>
                            <span class="block text-xs font-medium text-slate-400 capitalize">{{ auth()->user()->role ?? 'Admin' }}</span>
                        </div>
                    </button>

                    <!-- Dropdown Content -->
                    <div x-show="profileDropdownOpen"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                         class="absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50">
                        <div class="px-3.5 py-3 border-b border-slate-100 mb-1">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Signed in as</p>
                            <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->email ?? '-' }}</p>
                        </div>
                        
                        <a href="{{ route('dashboard') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                            <i class="fas fa-home fa-sm w-5 text-slate-400 mr-2.5"></i>
                            Dashboard
                        </a>

                        <div class="border-t border-slate-100 my-1"></div>

                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <button type="button" onclick="confirmLogout(event)" class="w-full text-left flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium text-rose-600 hover:bg-rose-50 transition-colors">
                                <i class="fas fa-sign-out-alt fa-sm w-5 text-rose-500 mr-2.5"></i>
                                Keluar Aplikasi
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        class="md:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Overlay / List -->
        <div x-show="mobileMenuOpen"
             x-transition
             class="md:hidden py-4 border-t border-slate-100 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-slate-950 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Dashboard</a>
            <a href="{{ route('stock-ins.index') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('stock-ins.*') ? 'bg-slate-950 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Stok Masuk</a>
            <a href="{{ route('stock-outs.index') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('stock-outs.*') ? 'bg-slate-950 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Stok Keluar</a>
            <a href="{{ route('products.index') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('products.*') ? 'bg-slate-950 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Produk</a>
            <a href="{{ route('blocks.index') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('blocks.*') ? 'bg-slate-950 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Blok Lahan</a>
            <div class="pt-2 border-t border-slate-100">
                <span class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Master Data</span>
                <a href="{{ route('product-categories.index') }}" class="block px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100">Kategori Produk</a>
                <a href="{{ route('units-of-measure.index') }}" class="block px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100">Satuan (UOM)</a>
                <a href="{{ route('suppliers.index') }}" class="block px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100">Mitra Supplier</a>
            </div>
        </div>
    </div>
</header>
