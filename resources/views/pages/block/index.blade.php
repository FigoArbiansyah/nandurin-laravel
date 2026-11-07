@extends('layouts.main')

@section('title', 'Data Blok')

@section('breadcrumb')
    <li class="breadcrumb-item active">Blok</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Blok Pertanian / Perkebunan</h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('blocks.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Tambah Blok
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Pencarian -->
                    <div class="row mb-3">
                        <div class="col-md-4 ml-auto">
                            <form action="{{ route('blocks.index') }}" method="GET">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Cari nama, afdeling, tanaman..." value="{{ $search ?? '' }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-default" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if (!empty($search))
                                            <a href="{{ route('blocks.index') }}" class="btn btn-outline-secondary"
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
                                    <th>Nama Blok</th>
                                    <th style="width: 200px;">Afdeling / Divisi</th>
                                    <th style="width: 150px;">Luas (Ha)</th>
                                    <th style="width: 200px;">Jenis Tanaman</th>
                                    <th style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($blocks as $index => $block)
                                    <tr>
                                        <td class="text-center">
                                            {{ $blocks->firstItem() + $index }}
                                        </td>
                                        <td class="font-weight-bold text-dark">
                                            {{ $block->name }}
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary px-2 py-1">
                                                <i class="fas fa-layer-group fa-xs mr-1"></i> {{ $block->division }}
                                            </span>
                                        </td>
                                        <td class="text-right font-weight-bold text-primary">
                                            {{ number_format($block->area_ha, 2, ',', '.') }} Ha
                                        </td>
                                        <td>
                                            <span class="badge badge-info px-2 py-1">
                                                <i class="fas fa-seedling fa-xs mr-1"></i> {{ $block->crop_type }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('blocks.edit', $block) }}"
                                                    class="btn btn-warning text-white" title="Edit">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger"
                                                    onclick="deleteBlock({{ $block->id }}, '{{ addslashes($block->name) }}')"
                                                    title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <form id="delete-form-{{ $block->id }}"
                                                action="{{ route('blocks.destroy', $block) }}" method="POST"
                                                style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                            @if (!empty($search))
                                                Tidak ditemukan blok dengan kata kunci "<strong>{{ $search }}</strong>".
                                            @else
                                                Belum ada data blok.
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
                            Menampilkan {{ $blocks->firstItem() ?? 0 }} sampai {{ $blocks->lastItem() ?? 0 }} dari {{ $blocks->total() }} blok
                        </div>
                        <div>
                            {{ $blocks->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function deleteBlock(id, name) {
            Swal.fire({
                title: 'Hapus Blok?',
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
