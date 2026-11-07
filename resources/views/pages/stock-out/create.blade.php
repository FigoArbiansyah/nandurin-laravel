@extends('layouts.main')

@section('title', 'Catat Stok Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stock-outs.index') }}">Stok Keluar</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-danger">
                <div class="card-header">
                    <h3 class="card-title">Form Pengeluaran Barang ke Lahan</h3>
                </div>

                <form action="{{ route('stock-outs.store') }}" method="POST" id="form-stock-out">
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
                                <label for="doc_no">No. Dokumen / BKB <span class="text-danger">*</span></label>
                                <input type="text" name="doc_no" id="doc_no"
                                    class="form-control @error('doc_no') is-invalid @enderror"
                                    value="{{ old('doc_no', $defaultDocNo) }}" required>
                                @error('doc_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label for="block_id">Blok Lahan / Afdeling Tujuan <span class="text-danger">*</span></label>
                                <select name="block_id" id="block_id"
                                    class="form-control @error('block_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Blok --</option>
                                    @foreach ($blocks as $blk)
                                        <option value="{{ $blk->id }}" {{ old('block_id') == $blk->id ? 'selected' : '' }}>
                                            {{ $blk->name }} ({{ $blk->division }} - {{ $blk->crop_type }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('block_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label for="date">Tanggal Pengeluaran <span class="text-danger">*</span></label>
                                <input type="date" name="date" id="date"
                                    class="form-control @error('date') is-invalid @enderror"
                                    value="{{ old('date', date('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label for="purpose">Tujuan Penggunaan <span class="text-danger">*</span></label>
                                <input type="text" name="purpose" id="purpose"
                                    class="form-control @error('purpose') is-invalid @enderror"
                                    value="{{ old('purpose') }}" placeholder="Contoh: Pemupukan NPK TM-1" required>
                                @error('purpose')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 form-group">
                                <label for="notes">Catatan Tambahan</label>
                                <input type="text" name="notes" id="notes"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    value="{{ old('notes') }}" placeholder="Contoh: Diserahkan ke Mandor Lapangan Pak Joko">
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <!-- Detail Item Table -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0 font-weight-bold text-dark">
                                <i class="fas fa-boxes mr-1 text-danger"></i> Rincian Barang yang Dikeluarkan
                            </h5>
                            <button type="button" class="btn btn-outline-danger btn-sm" id="btn-add-item">
                                <i class="fas fa-plus mr-1"></i> Tambah Baris Barang
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="table-items">
                                <thead class="thead-light">
                                    <tr class="text-center">
                                        <th style="min-width: 320px;">Produk <span class="text-danger">*</span></th>
                                        <th style="width: 140px;">Satuan</th>
                                        <th style="width: 140px;">Stok Tersedia</th>
                                        <th style="width: 180px;">Jumlah Keluar (Qty) <span class="text-danger">*</span></th>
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
                        <a href="{{ route('stock-outs.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-save mr-1"></i> Simpan Transaksi Keluar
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

        function addRow(productId = '', qty = '') {
            let options = '<option value="">-- Pilih Produk --</option>';
            productsData.forEach(p => {
                const selected = p.id == productId ? 'selected' : '';
                const uomCode = p.uom ? p.uom.code : '';
                options += `<option value="${p.id}" data-uom="${uomCode}" data-stock="${p.current_stock}" ${selected}>[${p.sku}] ${p.name}</option>`;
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
                    <td class="text-right align-middle font-weight-bold" id="stock-${rowIndex}">
                        -
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0.01" name="items[${rowIndex}][qty]" id="qty-${rowIndex}"
                            class="form-control text-right" value="${qty}" placeholder="0.00" required>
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
            const selectedOpt = select.find('option:selected');
            const uom = selectedOpt.data('uom') || '-';
            const stock = parseFloat(selectedOpt.data('stock')) || 0;

            $(`#uom-${idx}`).text(uom);
            $(`#stock-${idx}`).text(stock.toLocaleString('id-ID', { minimumFractionDigits: 2 }));
            $(`#qty-${idx}`).attr('max', stock);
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

