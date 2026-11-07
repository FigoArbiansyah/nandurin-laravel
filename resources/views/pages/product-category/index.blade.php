@extends('layouts.main')

@section('title', 'Kategori Produk')

@section('breadcrumb')
    <li class="breadcrumb-item active">Kategori Produk</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Kategori Produk</h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('product-categories.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Tambah Kategori
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Pencarian -->
                    <div class="row mb-3">
                        <div class="col-md-4 ml-auto">
                            <form action="{{ route('product-categories.index') }}" method="GET">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Cari nama atau deskripsi..." value="{{ $search ?? '' }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-default" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if (!empty($search))
                                            <a href="{{ route('product-categories.index') }}" class="btn btn-outline-secondary"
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
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th style="width: 140px;">Jumlah Produk</th>
                                    <th style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $index => $category)
                                    <tr>
                                        <td class="text-center">
                                            {{ $categories->firstItem() + $index }}
                                        </td>
                                        <td class="font-weight-bold text-dark">
                                            {{ $category->name }}
                                        </td>
                                        <td>
                                            {{ $category->description ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('products.index', ['category_id' => $category->id]) }}"
                                                class="badge badge-info px-2 py-1"
                                                title="Lihat produk di kategori {{ $category->name }}">
                                                <i class="fas fa-boxes fa-xs mr-1"></i> {{ $category->products_count }} Produk
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('product-categories.edit', $category) }}"
                                                    class="btn btn-warning text-white" title="Edit">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger"
                                                    onclick="deleteCategory({{ $category->id }}, '{{ addslashes($category->name) }}')"
                                                    title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <form id="delete-form-{{ $category->id }}"
                                                action="{{ route('product-categories.destroy', $category) }}" method="POST"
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
                                                Tidak ditemukan kategori dengan kata kunci "<strong>{{ $search }}</strong>".
                                            @else
                                                Belum ada data kategori produk.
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
                            Menampilkan {{ $categories->firstItem() ?? 0 }} sampai {{ $categories->lastItem() ?? 0 }} dari {{ $categories->total() }} kategori
                        </div>
                        <div>
                            {{ $categories->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function deleteCategory(id, name) {
            Swal.fire({
                title: 'Hapus Kategori?',
                text: `Apakah Anda yakin ingin menghapus kategori "${name}"?`,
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

