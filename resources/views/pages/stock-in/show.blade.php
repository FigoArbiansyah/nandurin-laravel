@extends('layouts.main')

@section('title', 'Detail Stok Masuk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stock-ins.index') }}">Stok Masuk</a></li>
    <li class="breadcrumb-item active">{{ $stockIn->doc_no }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="invoice p-3 mb-3">
                <div class="row">
                    <div class="col-12">
                        <h4>
                            <i class="fas fa-arrow-circle-down text-success mr-1"></i> Bukti Penerimaan Barang
                            <small class="float-right">Tanggal: {{ $stockIn->date->format('d/m/Y') }}</small>
                        </h4>
                    </div>
                </div>

                <div class="row invoice-info mt-3">
                    <div class="col-sm-4 invoice-col">
                        Dari supplier
                        <address>
                            <strong>{{ $stockIn->supplier?->name }}</strong><br>
                            {{ $stockIn->supplier?->address ?? '-' }}<br>
                            Telp: {{ $stockIn->supplier?->phone ?? '-' }}
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        Dicatat oleh
                        <address>
                            <strong>{{ $stockIn->user?->name }}</strong><br>
                            {{ $stockIn->user?->email }}<br>
                            {{ $stockIn->created_at->format('d/m/Y H:i') }}
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        <b>No. Dokumen:</b> {{ $stockIn->doc_no }}<br>
                        <b>Jenis barang:</b> {{ $stockIn->details->count() }} item<br>
                        <b>Total Nilai Faktur:</b> <span class="text-success font-weight-bold">Rp {{ number_format($stockIn->total_amount, 2, ',', '.') }}</span>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th>SKU</th>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th class="text-right">Qty</th>
                                    <th>Satuan</th>
                                    <th class="text-right">Harga Beli Satuan</th>
                                    <th class="text-right">Subtotal</th>
                                    <th>Kedaluwarsa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stockIn->details as $i => $detail)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td><code>{{ $detail->product?->sku }}</code></td>
                                        <td class="font-weight-bold">{{ $detail->product?->name }}</td>
                                        <td>{{ $detail->product?->category?->name ?? '-' }}</td>
                                        <td class="text-right">{{ number_format($detail->qty, 2, ',', '.') }}</td>
                                        <td>{{ $detail->product?->uom?->code ?? '-' }}</td>
                                        <td class="text-right">Rp {{ number_format($detail->unit_price, 2, ',', '.') }}</td>
                                        <td class="text-right font-weight-bold">Rp {{ number_format($detail->subtotal, 2, ',', '.') }}</td>
                                        <td>{{ $detail->expiry_date?->format('d/m/Y') ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-right">Total:</th>
                                    <th class="text-right">{{ number_format($stockIn->details->sum('qty'), 2, ',', '.') }}</th>
                                    <th></th>
                                    <th class="text-right">Total Faktur:</th>
                                    <th class="text-right text-success font-weight-bold" style="font-size: 1.05rem;">
                                        Rp {{ number_format($stockIn->total_amount, 2, ',', '.') }}
                                    </th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                @if ($stockIn->notes)
                    <div class="row">
                        <div class="col-12">
                            <p class="lead mb-1">Catatan</p>
                            <p class="text-muted well well-sm shadow-none">{{ $stockIn->notes }}</p>
                        </div>
                    </div>
                @endif

                <div class="row no-print mt-2">
                    <div class="col-12">
                        <a href="{{ route('stock-ins.index') }}" class="btn btn-default">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="button" class="btn btn-danger float-right" style="margin-right: 5px;"
                            onclick="deleteStockIn({{ $stockIn->id }}, '{{ addslashes($stockIn->doc_no) }}')">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                        <button type="button" class="btn btn-default float-right" style="margin-right: 5px;"
                            onclick="window.print()">
                            <i class="fas fa-print mr-1"></i> Cetak
                        </button>
                        <form id="delete-form-{{ $stockIn->id }}" action="{{ route('stock-ins.destroy', $stockIn) }}"
                            method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function deleteStockIn(id, docNo) {
            Swal.fire({
                title: 'Hapus Transaksi?',
                text: `Transaksi "${docNo}" akan dihapus dan stok yang masuk akan dikurangi kembali.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                showClass: { popup: 'swal2-noanimation' },
                hideClass: { popup: '' }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            });
        }
    </script>
@endpush
