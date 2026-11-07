@extends('layouts.main')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ \App\Models\Supplier::count() }}</h3>
                    <p>Total Suppliers</p>
                </div>
                <div class="icon">
                    <i class="fas fa-truck-loading"></i>
                </div>
                <a href="{{ route('suppliers.index') }}" class="small-box-footer">
                    Kelola Supplier <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ \App\Models\Block::count() }}</h3>
                    <p>Total Blocks</p>
                </div>
                <div class="icon">
                    <i class="fas fa-vector-square"></i>
                </div>
                <a href="{{ route('blocks.index') }}" class="small-box-footer">
                    Kelola Blok <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ \App\Models\Product::count() }}</h3>
                    <p>Total Produk</p>
                </div>
                <div class="icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <a href="{{ route('products.index') }}" class="small-box-footer">
                    Kelola Produk <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ \App\Models\User::count() }}</h3>
                    <p>Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stock Transactions Row -->
    <div class="row">
        <div class="col-lg-6 col-12">
            <div class="card card-outline card-success">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-arrow-circle-down text-success mr-1"></i> Transaksi Stok Masuk Terakhir
                    </h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('stock-ins.create') }}" class="btn btn-xs btn-success mr-1">
                            <i class="fas fa-plus"></i> Tambah
                        </a>
                        <a href="{{ route('stock-ins.index') }}" class="btn btn-xs btn-outline-secondary">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>No. Dokumen</th>
                                    <th>Supplier</th>
                                    <th>Tanggal</th>
                                    <th class="text-right">Total Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (\App\Models\StockIn::with(['supplier', 'details'])->latest('date')->latest('id')->take(5)->get() as $item)
                                    <tr>
                                        <td>
                                            <a href="{{ route('stock-ins.show', $item) }}" class="font-weight-bold">
                                                {{ $item->doc_no }}
                                            </a>
                                        </td>
                                        <td>{{ $item->supplier?->name ?? '-' }}</td>
                                        <td>{{ $item->date->format('d/m/Y') }}</td>
                                        <td class="text-right font-weight-bold text-success">
                                            +{{ number_format($item->details->sum('qty'), 2, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-3 text-muted">Belum ada transaksi stok masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-12">
            <div class="card card-outline card-danger">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-arrow-circle-up text-danger mr-1"></i> Transaksi Stok Keluar Terakhir
                    </h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('stock-outs.create') }}" class="btn btn-xs btn-danger mr-1">
                            <i class="fas fa-plus"></i> Tambah
                        </a>
                        <a href="{{ route('stock-outs.index') }}" class="btn btn-xs btn-outline-secondary">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>No. Dokumen</th>
                                    <th>Blok Tujuan</th>
                                    <th>Tanggal</th>
                                    <th class="text-right">Total Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (\App\Models\StockOut::with(['block', 'details'])->latest('date')->latest('id')->take(5)->get() as $item)
                                    <tr>
                                        <td>
                                            <a href="{{ route('stock-outs.show', $item) }}" class="font-weight-bold">
                                                {{ $item->doc_no }}
                                            </a>
                                        </td>
                                        <td>{{ $item->block?->name ?? '-' }}</td>
                                        <td>{{ $item->date->format('d/m/Y') }}</td>
                                        <td class="text-right font-weight-bold text-danger">
                                            -{{ number_format($item->details->sum('qty'), 2, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-3 text-muted">Belum ada transaksi stok keluar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
