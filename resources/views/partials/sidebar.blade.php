<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('icon.png') }}" alt="Nandurin Logo" class="brand-image" style="opacity: .8">
        <span class="brand-text font-weight-light">Nandurin 1.0</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        @auth
            <div class="user-panel mt-3 pb-3 d-flex">
                <div class="info">
                    <a href="#" class="d-block">{{ auth()->user()->name }}</a>
                </div>
            </div>
        @endauth

        <!-- SidebarSearch Form -->
        <div class="form-inline mt-3">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                    aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        @php
            $menus = [
                (object) [
                    'title' => 'Dashboard',
                    'url' => route('dashboard'),
                    'route' => 'dashboard*',
                    'icon' => 'fas fa-th',
                ],
                (object) [
                    'title' => 'Supplier',
                    'url' => route('suppliers.index'),
                    'route' => 'suppliers.*',
                    'icon' => 'fas fa-truck-loading',
                ],
                (object) [
                    'title' => 'Block',
                    'url' => route('blocks.index'),
                    'route' => 'blocks.*',
                    'icon' => 'fas fa-vector-square',
                ],
                (object) [
                    'title' => 'Kategori Produk',
                    'url' => route('product-categories.index'),
                    'route' => 'product-categories.*',
                    'icon' => 'fas fa-tags',
                ],
                (object) [
                    'title' => 'Satuan (UOM)',
                    'url' => route('units-of-measure.index'),
                    'route' => 'units-of-measure.*',
                    'icon' => 'fas fa-balance-scale',
                ],
                (object) [
                    'title' => 'Produk',
                    'url' => route('products.index'),
                    'route' => 'products.*',
                    'icon' => 'fas fa-boxes',
                ],
                (object) [
                    'title' => 'Stok Masuk',
                    'url' => route('stock-ins.index'),
                    'route' => 'stock-ins.*',
                    'icon' => 'fas fa-arrow-circle-down text-success',
                ],
                (object) [
                    'title' => 'Stok Keluar',
                    'url' => route('stock-outs.index'),
                    'route' => 'stock-outs.*',
                    'icon' => 'fas fa-arrow-circle-up text-danger',
                ],
            ];
        @endphp

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                @foreach ($menus as $menu)
                    <li class="nav-item">
                        <a href="{{ $menu->url }}"
                            class="nav-link {{ request()->routeIs($menu->route) ? 'active' : '' }}">
                            <i class="nav-icon {{ $menu->icon }}"></i>
                            <p>{{ $menu->title }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
