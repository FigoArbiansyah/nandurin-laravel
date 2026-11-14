@extends('layouts.main')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
    {{-- Ringkasan --}}
    <div class="row">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-boxes"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Produk</span>
                    <span class="info-box-number">{{ number_format($totalProducts) }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon {{ $totalLowStockCount > 0 ? 'bg-danger' : 'bg-success' }} elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Stok Menipis</span>
                    <span class="info-box-number">{{ number_format($totalLowStockCount) }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-vector-square"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Blok ({{ number_format($totalBlocks) }})</span>
                    <span class="info-box-number">
                        {{ number_format($totalAreaHa, 2, ',', '.') }} <small>Ha</small>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-truck-loading"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Supplier</span>
                    <span class="info-box-number">{{ number_format($totalSuppliers) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Valuasi Finansial & HPP --}}
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="info-box bg-gradient-primary">
                <span class="info-box-icon"><i class="fas fa-coins"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text font-weight-bold">Total Valuasi Aset Gudang</span>
                    <span class="info-box-number" style="font-size: 1.4rem;">
                        Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}
                    </span>
                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Metode Rata-rata Bergerak (Weighted Moving Average)
                    </span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="info-box bg-gradient-danger">
                <span class="info-box-icon"><i class="fas fa-file-invoice-dollar"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text font-weight-bold">Biaya Pemakaian Lahan (Bulan Ini)</span>
                    <span class="info-box-number" style="font-size: 1.4rem;">
                        Rp {{ number_format($totalStockOutCostThisMonth, 0, ',', '.') }}
                    </span>
                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Total serapan HPP persediaan periode {{ now()->translatedFormat('F Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Peringatan stok --}}
    @if ($lowStockProducts->isNotEmpty())
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Stok di bawah batas minimum
                </h3>
                <div class="card-tools">
                    <a href="{{ route('products.index') }}" class="btn btn-tool" title="Lihat semua produk">
                        <i class="fas fa-external-link-alt"></i>
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-right">Stok</th>
                            <th class="text-right">Minimum</th>
                            <th style="width: 100px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lowStockProducts as $low)
                            <tr>
                                <td>{{ $low->sku }}</td>
                                <td>{{ $low->name }}</td>
                                <td>{{ $low->category?->name ?? '-' }}</td>
                                <td class="text-right text-danger font-weight-bold">
                                    {{ number_format($low->current_stock, 2, ',', '.') }} {{ $low->uom?->code }}
                                </td>
                                <td class="text-right text-muted">
                                    {{ number_format($low->min_stock, 2, ',', '.') }} {{ $low->uom?->code }}
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('stock-ins.create') }}" class="btn btn-xs btn-success">
                                        <i class="fas fa-plus mr-1"></i> Restock
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="row">
        {{-- Stok masuk terakhir --}}
        <div class="col-lg-6">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">Stok Masuk Terakhir</h3>
                    <div class="card-tools">
                        <a href="{{ route('stock-ins.create') }}" class="btn btn-tool" title="Catat stok masuk">
                            <i class="fas fa-plus"></i>
                        </a>
                        <a href="{{ route('stock-ins.index') }}" class="btn btn-tool" title="Lihat semua">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Dokumen</th>
                                <th>Supplier</th>
                                <th>Tanggal</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Total Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentStockIns as $in)
                                <tr>
                                    <td><a href="{{ route('stock-ins.show', $in) }}" class="font-weight-bold">{{ $in->doc_no }}</a></td>
                                    <td>{{ $in->supplier?->name ?? '-' }}</td>
                                    <td>{{ $in->date?->format('d/m/Y') }}</td>
                                    <td class="text-right text-success font-weight-bold">
                                        +{{ number_format($in->details->sum('qty'), 2, ',', '.') }}
                                    </td>
                                    <td class="text-right font-weight-bold text-dark">
                                        Rp {{ number_format($in->total_amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Stok keluar terakhir --}}
        <div class="col-lg-6">
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title">Stok Keluar Terakhir</h3>
                    <div class="card-tools">
                        <a href="{{ route('stock-outs.create') }}" class="btn btn-tool" title="Catat stok keluar">
                            <i class="fas fa-plus"></i>
                        </a>
                        <a href="{{ route('stock-outs.index') }}" class="btn btn-tool" title="Lihat semua">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Dokumen</th>
                                <th>Blok</th>
                                <th>Tujuan</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Total Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentStockOuts as $out)
                                <tr>
                                    <td><a href="{{ route('stock-outs.show', $out) }}" class="font-weight-bold">{{ $out->doc_no }}</a></td>
                                    <td>{{ $out->block?->name ?? '-' }}</td>
                                    <td class="text-truncate" style="max-width: 140px;" title="{{ $out->purpose }}">
                                        {{ $out->purpose }}
                                    </td>
                                    <td class="text-right text-danger font-weight-bold">
                                        -{{ number_format($out->details->sum('qty'), 2, ',', '.') }}
                                    </td>
                                    <td class="text-right font-weight-bold text-dark">
                                        Rp {{ number_format($out->total_cost, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
