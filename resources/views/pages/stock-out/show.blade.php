@extends('layouts.main')

@section('title', 'Detail Stok Keluar ' . $stockOut->doc_no)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stock-outs.index') }}">Stok Keluar</a></li>
    <li class="breadcrumb-item active">{{ $stockOut->doc_no }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Invoice Style Card -->
            <div class="invoice p-3 mb-3">
                <!-- Title Row -->
                <div class="row mb-3">
                    <div class="col-12">
                        <h4>
                            <i class="fas fa-boxes text-danger mr-2"></i> Bukti Pengeluaran Barang / Bon Pengeluaran (Stok Keluar)
                            <small class="float-right text-muted">Tanggal: {{ $stockOut->date->format('d/m/Y') }}</small>
                        </h4>
                    </div>
                </div>

                <!-- Info Row -->
                <div class="row invoice-info mb-4">
                    <div class="col-sm-4 invoice-col">
                        <strong>Dialokasikan ke Lahan:</strong>
                        <address class="mb-0">
                            <strong>{{ $stockOut->block?->name }}</strong><br>
                            Afdeling / Divisi: {{ $stockOut->block?->division }}<br>
                            Jenis Tanaman: {{ $stockOut->block?->crop_type }} ({{ number_format($stockOut->block?->area_ha, 2, ',', '.') }} Ha)
                        </address>
                    </div>

                    <div class="col-sm-4 invoice-col">
                        <strong>Petugas Pengeluaran:</strong>
                        <address class="mb-0">
                            <strong>{{ $stockOut->user?->name }}</strong><br>
                            Email: {{ $stockOut->user?->email }}<br>
                            Waktu Catat: {{ $stockOut->created_at->format('d/m/Y H:i') }} WIB
                        </address>
                    </div>

                    <div class="col-sm-4 invoice-col">
                        <b>No. Dokumen:</b> {{ $stockOut->doc_no }}<br>
                        <b>Tujuan:</b> <span class="badge badge-light border">{{ $stockOut->purpose }}</span><br>
                        <b>Total Item:</b> {{ $stockOut->details->count() }} jenis barang<br>
                        <b>Catatan:</b> {{ $stockOut->notes ?? '-' }}
                    </div>
                </div>

                <!-- Table Row -->
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead class="thead-light">
                                <tr class="text-center">
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 140px;">SKU</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th style="width: 150px;">Jumlah Dikeluarkan</th>
                                    <th style="width: 100px;">Satuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stockOut->details as $index => $detail)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>
                                            <span class="badge badge-light border text-monospace">
                                                {{ $detail->product?->sku }}
                                            </span>
                                        </td>
                                        <td class="font-weight-bold">{{ $detail->product?->name }}</td>
                                        <td>
                                            <span class="badge badge-info">{{ $detail->product?->category?->name ?? '-' }}</span>
                                        </td>
                                        <td class="text-right font-weight-bold text-danger">
                                            -{{ number_format($detail->qty, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center">{{ $detail->product?->uom?->code ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Button Row -->
                <div class="row no-print mt-3">
                    <div class="col-12 d-flex justify-content-between">
                        <a href="{{ route('stock-outs.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
                        </a>
                        <div>
                            <button type="button" class="btn btn-default" onclick="window.print()">
                                <i class="fas fa-print mr-1"></i> Cetak Dokumen
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

