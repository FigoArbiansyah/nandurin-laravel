@extends('layouts.main')

@section('title', 'Catat Stok Masuk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stock-ins.index') }}">Stok Masuk</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
    <form action="{{ route('stock-ins.store') }}" method="POST" id="form-stock-in" novalidate>
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5><i class="icon fas fa-ban"></i> Data belum valid</h5>
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            {{-- Header dokumen --}}
            <div class="col-lg-4">
                <div class="card card-success card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Dokumen</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="doc_no">No. Dokumen <span class="text-danger">*</span></label>
                            <input type="text" name="doc_no" id="doc_no"
                                class="form-control @error('doc_no') is-invalid @enderror"
                                value="{{ old('doc_no', $defaultDocNo) }}" required>
                            @error('doc_no')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                            <select name="supplier_id" id="supplier_id"
                                class="form-control select2 @error('supplier_id') is-invalid @enderror" required
                                data-placeholder="Pilih supplier">
                                <option value=""></option>
                                @foreach ($suppliers as $sup)
                                    <option value="{{ $sup->id }}" @selected(old('supplier_id') == $sup->id)>
                                        {{ $sup->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="date">Tanggal Penerimaan <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="date"
                                class="form-control @error('date') is-invalid @enderror"
                                value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="notes">Catatan</label>
                            <textarea name="notes" id="notes" rows="3"
                                class="form-control @error('notes') is-invalid @enderror"
                                placeholder="No. PO / surat jalan, kondisi barang, dll.">{{ old('notes') }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rincian barang --}}
            <div class="col-lg-8">
                <div class="card card-success card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Rincian Barang Diterima & Harga Beli</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-success btn-sm" id="btn-add-item">
                                <i class="fas fa-plus mr-1"></i> Tambah Barang
                            </button>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover" id="table-items">
                            <thead>
                                <tr>
                                    <th style="min-width: 220px;">Produk</th>
                                    <th style="width: 140px;">Qty</th>
                                    <th style="width: 160px;">Harga Beli Satuan</th>
                                    <th style="width: 150px;" class="text-right">Subtotal</th>
                                    <th style="width: 140px;">Kedaluwarsa</th>
                                    <th style="width: 40px;"></th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <td class="text-right font-weight-bold">Total Kuantitas:</td>
                                    <td class="font-weight-bold" id="total-qty">0,00</td>
                                    <td class="text-right font-weight-bold">Total Nilai Faktur:</td>
                                    <td class="text-right font-weight-bold text-success" id="total-amount" style="font-size: 1.05rem;">Rp 0</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('stock-ins.index') }}" class="btn btn-default">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success float-right">
                            <i class="fas fa-save mr-1"></i> Simpan Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const products = @json($products);
        const oldItems = @json(old('items', []));
        let rowIndex = 0;

        const fmt = n => Number(n).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const fmtRp = n => 'Rp ' + Number(n).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });

        function productOptions(selectedId) {
            let html = '<option value=""></option>';
            products.forEach(p => {
                const uom = p.uom ? p.uom.code : '';
                const lastPrice = p.last_purchase_price || p.cost_price || 0;
                html += `<option value="${p.id}" data-uom="${uom}" data-last-price="${lastPrice}" ${p.id == selectedId ? 'selected' : ''}>[${p.sku}] ${p.name}</option>`;
            });
            return html;
        }

        function addRow(item = {}) {
            const i = rowIndex++;
            const row = $(`
                <tr data-row="${i}">
                    <td>
                        <select name="items[${i}][product_id]" class="form-control select-product" required
                            data-placeholder="Pilih produk">${productOptions(item.product_id)}</select>
                    </td>
                    <td>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0.01" name="items[${i}][qty]"
                                class="form-control text-right input-qty" value="${item.qty ?? ''}" placeholder="0" required>
                            <div class="input-group-append"><span class="input-group-text uom-label">-</span></div>
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="number" step="0.01" min="0" name="items[${i}][unit_price]"
                                class="form-control text-right input-price" value="${item.unit_price ?? ''}" placeholder="0" required>
                        </div>
                    </td>
                    <td class="text-right align-middle font-weight-bold subtotal-cell">
                        Rp 0
                    </td>
                    <td>
                        <input type="date" name="items[${i}][expiry_date]" class="form-control" value="${item.expiry_date ?? ''}">
                    </td>
                    <td class="text-center align-middle">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove" title="Hapus baris">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            `);
            $('#table-items tbody').append(row);
            row.find('.select-product').select2({ theme: 'bootstrap4', width: '100%', allowClear: true });
            syncRow(row, false);
        }

        function syncRow(row, autoPrice = true) {
            const opt = row.find('.select-product option:selected');
            const uom = opt.data('uom') || '-';
            row.find('.uom-label').text(uom);

            const priceInput = row.find('.input-price');
            if (autoPrice && opt.val() && (!priceInput.val() || parseFloat(priceInput.val()) === 0)) {
                priceInput.val(opt.data('last-price') || '');
            }

            const qty = parseFloat(row.find('.input-qty').val()) || 0;
            const price = parseFloat(priceInput.val()) || 0;
            const subtotal = qty * price;
            row.find('.subtotal-cell').text(fmtRp(subtotal));

            updateTotal();
        }

        function updateTotal() {
            let totalQty = 0;
            let totalAmount = 0;

            $('#table-items tbody tr').each(function () {
                const qty = parseFloat($(this).find('.input-qty').val()) || 0;
                const price = parseFloat($(this).find('.input-price').val()) || 0;
                const subtotal = qty * price;

                $(this).find('.subtotal-cell').text(fmtRp(subtotal));

                totalQty += qty;
                totalAmount += subtotal;
            });

            $('#total-qty').text(fmt(totalQty));
            $('#total-amount').text(fmtRp(totalAmount));
        }

        $(function () {
            $('#supplier_id').select2({ theme: 'bootstrap4', width: '100%', allowClear: true });

            const initial = Object.values(oldItems);
            initial.length ? initial.forEach(addRow) : addRow();

            $('#btn-add-item').on('click', () => addRow());

            $('#table-items')
                .on('change', '.select-product', function () { syncRow($(this).closest('tr'), true); })
                .on('input', '.input-qty, .input-price', function () { syncRow($(this).closest('tr'), false); })
                .on('click', '.btn-remove', function () {
                    if ($('#table-items tbody tr').length <= 1) {
                        Swal.fire({
                            icon: 'info',
                            text: 'Minimal harus ada satu barang.',
                            showClass: { popup: 'swal2-noanimation' },
                            hideClass: { popup: '' }
                        });
                        return;
                    }
                    $(this).closest('tr').remove();
                    updateTotal();
                });
        });
    </script>
@endpush
