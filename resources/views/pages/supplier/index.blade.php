@extends('layouts.main')

@section('title', 'Data Supplier')

@section('breadcrumb')
    <li class="breadcrumb-item active">Supplier</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Supplier</h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Tambah Supplier
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Pencarian -->
                    <div class="row mb-3">
                        <div class="col-md-4 ml-auto">
                            <form action="{{ route('suppliers.index') }}" method="GET">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Cari nama, telp, alamat..." value="{{ $search ?? '' }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-default" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if (!empty($search))
                                            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary"
                                                title="Reset">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Data -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="thead-light">
                                <tr class="text-center">
                                    <th style="width: 60px;">No</th>
                                    <th>Nama Supplier</th>
                                    <th style="width: 200px;">No. Telepon</th>
                                    <th>Alamat</th>
                                    <th style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($suppliers as $index => $supplier)
                                    <tr>
                                        <td class="text-center">
                                            {{ $suppliers->firstItem() + $index }}
                                        </td>
                                        <td class="font-weight-bold text-dark">
                                            {{ $supplier->name }}
                                        </td>
                                        <td>
                                            @if ($supplier->phone)
                                                <a href="tel:{{ $supplier->phone }}" class="text-secondary">
                                                    <i class="fas fa-phone-alt fa-xs mr-1 text-info"></i> {{ $supplier->phone }}
                                                </a>
                                            @else
                                                <span class="text-muted font-italic">- Tidak ada -</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $supplier->address ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('suppliers.edit', $supplier) }}"
                                                    class="btn btn-warning text-white" title="Edit">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger"
                                                    onclick="deleteSupplier({{ $supplier->id }}, '{{ addslashes($supplier->name) }}')"
                                                    title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <form id="delete-form-{{ $supplier->id }}"
                                                action="{{ route('suppliers.destroy', $supplier) }}" method="POST"
                                                style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                            @if (!empty($search))
                                                Tidak ditemukan supplier dengan kata kunci "<strong>{{ $search }}</strong>".
                                            @else
                                                Belum ada data supplier.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted small">
                            Menampilkan {{ $suppliers->firstItem() ?? 0 }} sampai {{ $suppliers->lastItem() ?? 0 }} dari {{ $suppliers->total() }} supplier
                        </div>
                        <div>
                            {{ $suppliers->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function deleteSupplier(id, name) {
            Swal.fire({
                title: 'Hapus Supplier?',
                text: `Apakah Anda yakin ingin menghapus "${name}"? Tindakan ini tidak dapat dibatalkan.`,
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
