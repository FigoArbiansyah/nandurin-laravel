@extends('layouts.main')

@section('title', 'Detail Stok Masuk ' . $stockIn->doc_no)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stock-ins.index') }}">Stok Masuk</a></li>
    <li class="breadcrumb-item active">{{ $stockIn->doc_no }}</li>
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
                            <i class="fas fa-boxes text-success mr-2"></i> Bukti Penerimaan Barang (Stok Masuk)
                            <small class="float-right text-muted">Tanggal: {{ $stockIn->date->format('d/m/Y') }}</small>
                        </h4>
                    </div>
                </div>

                <!-- Info Row -->
                <div class="row invoice-info mb-4">
                    <div class="col-sm-4 invoice-col">
                        <strong>Diterima Dari Supplier:</strong>
                        <address class="mb-0">
                            <strong>{{ $stockIn->supplier?->name }}</strong><br>
                            Telepon: {{ $stockIn->supplier?->phone ?? '-' }}<br>
                            Alamat: {{ $stockIn->supplier?->address ?? '-' }}
                        </address>
                    </div>

                    <div class="col-sm-4 invoice-col">
                        <strong>Petugas Penerima:</strong>
                        <address class="mb-0">
                            <strong>{{ $stockIn->user?->name }}</strong><br>
                            Email: {{ $stockIn->user?->email }}<br>
                            Waktu Catat: {{ $stockIn->created_at->format('d/m/Y H:i') }} WIB
                        </address>
                    </div>

                    <div class="col-sm-4 invoice-col">
                        <b>No. Dokumen:</b> {{ $stockIn->doc_no }}<br>
                        <b>Total Item:</b> {{ $stockIn->details->count() }} jenis barang<br>
                        <b>Catatan:</b> {{ $stockIn->notes ?? '-' }}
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
                                    <th style="width: 150px;">Jumlah Diterima</th>
                                    <th style="width: 100px;">Satuan</th>
                                    <th style="width: 160px;">Tgl Kedaluwarsa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stockIn->details as $index => $detail)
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
                                        <td class="text-right font-weight-bold text-success">
                                            +{{ number_format($detail->qty, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center">{{ $detail->product?->uom?->code ?? '-' }}</td>
                                        <td class="text-center">
                                            @if ($detail->expiry_date)
                                                <i class="far fa-calendar-alt mr-1 text-muted"></i>
                                                {{ $detail->expiry_date->format('d/m/Y') }}
                                            @else
                                                <span class="text-muted font-italic">- Tidak ada -</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Button Row -->
                <div class="row no-print mt-3">
                    <div class="col-12 d-flex justify-content-between">
                        <a href="{{ route('stock-ins.index') }}" class="btn btn-outline-secondary">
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

