@extends('layouts.main')

@section('title', 'Detail Stok Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stock-outs.index') }}">Stok Keluar</a></li>
    <li class="breadcrumb-item active">{{ $stockOut->doc_no }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="invoice p-3 mb-3">
                <div class="row">
                    <div class="col-12">
                        <h4>
                            <i class="fas fa-arrow-circle-up text-danger mr-1"></i> Bukti Pengeluaran Barang (Alokasi Lahan)
                            <small class="float-right">Tanggal: {{ $stockOut->date->format('d/m/Y') }}</small>
                        </h4>
                    </div>
                </div>

                <div class="row invoice-info mt-3">
                    <div class="col-sm-4 invoice-col">
                        Tujuan blok
                        <address>
                            <strong>{{ $stockOut->block?->name }}</strong><br>
                            {{ $stockOut->block?->division }}<br>
                            {{ $stockOut->block?->crop_type }} &middot; {{ number_format($stockOut->block?->area_ha, 2, ',', '.') }} Ha
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        Dicatat oleh
                        <address>
                            <strong>{{ $stockOut->user?->name }}</strong><br>
                            {{ $stockOut->user?->email }}<br>
                            {{ $stockOut->created_at->format('d/m/Y H:i') }}
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        <b>No. Dokumen:</b> {{ $stockOut->doc_no }}<br>
                        <b>Tujuan:</b> <span class="badge badge-light border">{{ $stockOut->purpose }}</span><br>
                        <b>Total Biaya Bahan:</b> <span class="text-danger font-weight-bold">Rp {{ number_format($stockOut->total_cost, 2, ',', '.') }}</span>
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
                                    <th class="text-right">Qty Keluar</th>
                                    <th>Satuan</th>
                                    <th class="text-right">HPP Satuan</th>
                                    <th class="text-right">Subtotal Biaya</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stockOut->details as $i => $detail)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td><code>{{ $detail->product?->sku }}</code></td>
                                        <td class="font-weight-bold">{{ $detail->product?->name }}</td>
                                        <td>{{ $detail->product?->category?->name ?? '-' }}</td>
                                        <td class="text-right">{{ number_format($detail->qty, 2, ',', '.') }}</td>
                                        <td>{{ $detail->product?->uom?->code ?? '-' }}</td>
                                        <td class="text-right">Rp {{ number_format($detail->unit_cost, 2, ',', '.') }}</td>
                                        <td class="text-right font-weight-bold text-danger">Rp {{ number_format($detail->subtotal_cost, 2, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-right">Total:</th>
                                    <th class="text-right">{{ number_format($stockOut->details->sum('qty'), 2, ',', '.') }}</th>
                                    <th></th>
                                    <th class="text-right">Total Biaya Lahan:</th>
                                    <th class="text-right text-danger font-weight-bold" style="font-size: 1.05rem;">
                                        Rp {{ number_format($stockOut->total_cost, 2, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                @if ($stockOut->notes)
                    <div class="row">
                        <div class="col-12">
                            <p class="lead mb-1">Catatan</p>
                            <p class="text-muted well well-sm shadow-none">{{ $stockOut->notes }}</p>
                        </div>
                    </div>
                @endif

                <div class="row no-print mt-2">
                    <div class="col-12">
                        <a href="{{ route('stock-outs.index') }}" class="btn btn-default">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="button" class="btn btn-danger float-right" style="margin-right: 5px;"
                            onclick="deleteStockOut({{ $stockOut->id }}, '{{ addslashes($stockOut->doc_no) }}')">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                        <button type="button" class="btn btn-default float-right" style="margin-right: 5px;"
                            onclick="window.print()">
                            <i class="fas fa-print mr-1"></i> Cetak
                        </button>
                        <form id="delete-form-{{ $stockOut->id }}" action="{{ route('stock-outs.destroy', $stockOut) }}"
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
        function deleteStockOut(id, docNo) {
            Swal.fire({
                title: 'Hapus Transaksi?',
                text: `Transaksi "${docNo}" akan dihapus dan stok yang keluar akan dikembalikan.`,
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
