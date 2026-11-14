@extends('layouts.main')

@section('title', 'Transaksi Stok Masuk')

@section('breadcrumb')
    <li class="breadcrumb-item active">Stok Masuk</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-success">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Transaksi Stok Masuk</h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('stock-ins.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus mr-1"></i> Catat Stok Masuk
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter & Pencarian -->
                    <form action="{{ route('stock-ins.index') }}" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <select name="supplier_id" class="form-control form-control-sm" onchange="this.form.submit()">
                                    <option value="">-- Semua Supplier --</option>
                                    @foreach ($suppliers as $sup)
                                        <option value="{{ $sup->id }}" {{ ($supplierId ?? '') == $sup->id ? 'selected' : '' }}>
                                            {{ $sup->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="date" name="start_date" class="form-control form-control-sm"
                                    value="{{ $startDate ?? '' }}" title="Dari Tanggal">
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="date" name="end_date" class="form-control form-control-sm"
                                    value="{{ $endDate ?? '' }}" title="Sampai Tanggal">
                            </div>
                            <div class="col-md-5 mb-2">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Cari No Dok, supplier, produk..." value="{{ $search ?? '' }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-default" type="submit" title="Cari">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if (!empty($search) || !empty($supplierId) || !empty($startDate) || !empty($endDate))
                                            <a href="{{ route('stock-ins.index') }}" class="btn btn-outline-secondary"
                                                title="Reset Filter">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Tabel Data -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="thead-light">
                                <tr class="text-center">
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 150px;">No. Dokumen</th>
                                    <th style="width: 110px;">Tanggal</th>
                                    <th>Supplier</th>
                                    <th style="width: 100px;">Item</th>
                                    <th style="width: 110px;">Total Qty</th>
                                    <th style="width: 140px;">Total Nilai</th>
                                    <th>Petugas</th>
                                    <th style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($stockIns as $index => $item)
                                    <tr>
                                        <td class="text-center">
                                            {{ $stockIns->firstItem() + $index }}
                                        </td>
                                        <td>
                                            <a href="{{ route('stock-ins.show', $item) }}" class="font-weight-bold text-dark">
                                                {{ $item->doc_no }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            {{ $item->date ? $item->date->format('d/m/Y') : '-' }}
                                        </td>
                                        <td>
                                            <i class="fas fa-truck-loading fa-xs text-secondary mr-1"></i>
                                            {{ $item->supplier?->name ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-info px-2 py-1">
                                                {{ $item->details_count }} Barang
                                            </span>
                                        </td>
                                        <td class="text-right font-weight-bold text-success">
                                            +{{ number_format($item->details->sum('qty'), 2, ',', '.') }}
                                        </td>
                                        <td class="text-right font-weight-bold text-dark">
                                            Rp {{ number_format($item->total_amount, 2, ',', '.') }}
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <i class="fas fa-user-circle mr-1"></i> {{ $item->user?->name ?? '-' }}
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('stock-ins.show', $item) }}"
                                                    class="btn btn-info text-white" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger"
                                                    onclick="deleteStockIn({{ $item->id }}, '{{ addslashes($item->doc_no) }}')"
                                                    title="Hapus / Batalkan">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <form id="delete-form-{{ $item->id }}"
                                                action="{{ route('stock-ins.destroy', $item) }}" method="POST"
                                                style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">
                                            <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                            Belum ada transaksi stok masuk yang sesuai kriteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted small">
                            Menampilkan {{ $stockIns->firstItem() ?? 0 }} sampai {{ $stockIns->lastItem() ?? 0 }} dari {{ $stockIns->total() }} transaksi
                        </div>
                        <div>
                            {{ $stockIns->links() }}
                        </div>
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
                text: `Apakah Anda yakin ingin menghapus transaksi "${docNo}"? Mutasi stok masuk akan dibatalkan/dikurangi kembali.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                showClass: {
                    popup: 'swal2-noanimation'
                },
                hideClass: {
                    popup: ''
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            });
        }
    </script>
@endpush

