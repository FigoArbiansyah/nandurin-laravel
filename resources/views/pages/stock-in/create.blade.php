@extends('layouts.main')

@section('title', 'Catat Stok Masuk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stock-ins.index') }}">Stok Masuk</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Form Penerimaan Barang / Stok Masuk</h3>
                </div>

                <form action="{{ route('stock-ins.store') }}" method="POST" id="form-stock-in">
                    @csrf
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show">
                                <ul class="mb-0 pl-3">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        @endif

                        <!-- Header Transaksi -->
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label for="doc_no">No. Dokumen / Faktur <span class="text-danger">*</span></label>
                                <input type="text" name="doc_no" id="doc_no"
                                    class="form-control @error('doc_no') is-invalid @enderror"
                                    value="{{ old('doc_no', $defaultDocNo) }}" required>
                                @error('doc_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                                <select name="supplier_id" id="supplier_id"
                                    class="form-control @error('supplier_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach ($suppliers as $sup)
                                        <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>
                                            {{ $sup->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label for="date">Tanggal Penerimaan <span class="text-danger">*</span></label>
                                <input type="date" name="date" id="date"
                                    class="form-control @error('date') is-invalid @enderror"
                                    value="{{ old('date', date('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label for="notes">Catatan Tambahan</label>
                                <input type="text" name="notes" id="notes"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    value="{{ old('notes') }}" placeholder="Contoh: No PO / Surat Jalan">
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <!-- Detail Item Table -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0 font-weight-bold text-dark">
                                <i class="fas fa-boxes mr-1 text-success"></i> Rincian Barang Diterima
                            </h5>
                            <button type="button" class="btn btn-outline-success btn-sm" id="btn-add-item">
                                <i class="fas fa-plus mr-1"></i> Tambah Baris Barang
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="table-items">
                                <thead class="thead-light">
                                    <tr class="text-center">
                                        <th style="min-width: 320px;">Produk <span class="text-danger">*</span></th>
                                        <th style="width: 140px;">Satuan</th>
                                        <th style="width: 180px;">Jumlah Diterima (Qty) <span class="text-danger">*</span></th>
                                        <th style="width: 200px;">Tgl Kedaluwarsa (Opsional)</th>
                                        <th style="width: 80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Baris dinamis akan di-render di sini --}}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-end" style="gap: 4px;">
                        <a href="{{ route('stock-ins.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save mr-1"></i> Simpan Transaksi Masuk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const productsData = @json($products);
        let rowIndex = 0;

        function addRow(productId = '', qty = '', expiry = '') {
            let options = '<option value="">-- Pilih Produk --</option>';
            productsData.forEach(p => {
                const selected = p.id == productId ? 'selected' : '';
                const uomCode = p.uom ? p.uom.code : '';
                options += `<option value="${p.id}" data-uom="${uomCode}" ${selected}>[${p.sku}] ${p.name}</option>`;
            });

            const html = `
                <tr id="row-${rowIndex}">
                    <td>
                        <select name="items[${rowIndex}][product_id]" class="form-control select-product" required onchange="handleProductChange(${rowIndex})">
                            ${options}
                        </select>
                    </td>
                    <td class="text-center align-middle">
                        <span class="badge badge-light border px-2 py-1 font-weight-bold uom-badge" id="uom-${rowIndex}">-</span>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0.01" name="items[${rowIndex}][qty]" class="form-control text-right"
                            value="${qty}" placeholder="0.00" required>
                    </td>
                    <td>
                        <input type="date" name="items[${rowIndex}][expiry_date]" class="form-control" value="${expiry}">
                    </td>
                    <td class="text-center align-middle">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(${rowIndex})" title="Hapus Baris">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $('#table-items tbody').append(html);
            handleProductChange(rowIndex);
            rowIndex++;
        }

        function handleProductChange(idx) {
            const select = $(`#row-${idx} .select-product`);
            const uom = select.find('option:selected').data('uom') || '-';
            $(`#uom-${idx}`).text(uom);
        }

        function removeRow(idx) {
            if ($('#table-items tbody tr').length <= 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Minimal harus ada satu baris barang pada transaksi!',
                    showClass: { popup: 'swal2-noanimation' },
                    hideClass: { popup: '' }
                });
                return;
            }
            $(`#row-${idx}`).remove();
        }

        $(document).ready(function() {
            // Tambah baris awal
            addRow();

            $('#btn-add-item').on('click', function() {
                addRow();
            });
        });
    </script>
@endpush

