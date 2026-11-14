@extends('layouts.main')

@section('title', 'Data Produk')

@section('breadcrumb')
    <li class="breadcrumb-item active">Produk</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Produk & Sarana Produksi</h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Tambah Produk
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter & Pencarian -->
                    <form action="{{ route('products.index') }}" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <select name="category_id" class="form-control form-control-sm" onchange="this.form.submit()">
                                    <option value="">-- Semua Kategori --</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ ($categoryId ?? '') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <select name="uom_id" class="form-control form-control-sm" onchange="this.form.submit()">
                                    <option value="">-- Semua Satuan --</option>
                                    @foreach ($uoms as $u)
                                        <option value="{{ $u->id }}" {{ ($uomId ?? '') == $u->id ? 'selected' : '' }}>
                                            {{ $u->code }} - {{ $u->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 ml-auto mb-2">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Cari SKU, nama, satuan..." value="{{ $search ?? '' }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-default" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if (!empty($search) || !empty($categoryId) || !empty($uomId))
                                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary"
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
                                    <th style="width: 120px;">SKU</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th style="width: 80px;">Satuan</th>
                                    <th style="width: 100px;">Stok</th>
                                    <th style="width: 130px;">HPP (Avg)</th>
                                    <th style="width: 140px;">Nilai Stok</th>
                                    <th style="width: 90px;">Min. Stok</th>
                                    <th style="width: 90px;">Status</th>
                                    <th style="width: 110px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $index => $product)
                                    @php
                                        $isLowStock = (float) $product->current_stock <= (float) $product->min_stock;
                                        $inventoryValue = (float) $product->current_stock * (float) $product->cost_price;
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            {{ $products->firstItem() + $index }}
                                        </td>
                                        <td>
                                            <span class="badge badge-light border text-monospace px-2 py-1">
                                                {{ $product->sku }}
                                            </span>
                                        </td>
                                        <td class="font-weight-bold text-dark">
                                            {{ $product->name }}
                                        </td>
                                        <td>
                                            <span class="badge badge-info px-2 py-1">
                                                <i class="fas fa-tag fa-xs mr-1"></i> {{ $product->category?->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="text-center font-weight-bold">
                                            {{ $product->uom?->code ?? '-' }}
                                        </td>
                                        <td class="text-right font-weight-bold {{ $isLowStock ? 'text-danger' : 'text-success' }}">
                                            {{ number_format($product->current_stock, 2, ',', '.') }}
                                        </td>
                                        <td class="text-right text-muted">
                                            Rp {{ number_format($product->cost_price, 0, ',', '.') }}
                                        </td>
                                        <td class="text-right font-weight-bold text-dark">
                                            Rp {{ number_format($inventoryValue, 0, ',', '.') }}
                                        </td>
                                        <td class="text-right text-muted">
                                            {{ number_format($product->min_stock, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            @if ($isLowStock)
                                                <span class="badge badge-danger px-2 py-1">
                                                    <i class="fas fa-exclamation-triangle fa-xs mr-1"></i> Menipis
                                                </span>
                                            @else
                                                <span class="badge badge-success px-2 py-1">
                                                    <i class="fas fa-check-circle fa-xs mr-1"></i> Aman
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('products.edit', $product) }}"
                                                    class="btn btn-warning text-white" title="Edit">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger"
                                                    onclick="deleteProduct({{ $product->id }}, '{{ addslashes($product->name) }}')"
                                                    title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <form id="delete-form-{{ $product->id }}"
                                                action="{{ route('products.destroy', $product) }}" method="POST"
                                                style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center py-4 text-muted">
                                            <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                            @if (!empty($search) || !empty($categoryId))
                                                Tidak ditemukan produk dengan kriteria filter tersebut.
                                            @else
                                                Belum ada data produk.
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
                            Menampilkan {{ $products->firstItem() ?? 0 }} sampai {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk
                        </div>
                        <div>
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function deleteProduct(id, name) {
            Swal.fire({
                title: 'Hapus Produk?',
                text: `Apakah Anda yakin ingin menghapus produk "${name}"?`,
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

