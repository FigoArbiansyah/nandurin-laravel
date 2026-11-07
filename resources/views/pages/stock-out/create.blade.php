@extends('layouts.main')

@section('title', 'Catat Stok Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stock-outs.index') }}">Stok Keluar</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
    <form action="{{ route('stock-outs.store') }}" method="POST" id="form-stock-out" novalidate>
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
                <div class="card card-danger card-outline">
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
                            <label for="block_id">Blok Tujuan <span class="text-danger">*</span></label>
                            <select name="block_id" id="block_id"
                                class="form-control select2 @error('block_id') is-invalid @enderror" required
                                data-placeholder="Pilih blok">
                                <option value=""></option>
                                @foreach ($blocks as $blk)
                                    <option value="{{ $blk->id }}" @selected(old('block_id') == $blk->id)>
                                        {{ $blk->name }} &middot; {{ $blk->division }} &middot; {{ $blk->crop_type }}
                                    </option>
                                @endforeach
                            </select>
                            @error('block_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="date">Tanggal Pengeluaran <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="date"
                                class="form-control @error('date') is-invalid @enderror"
                                value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="purpose">Tujuan Penggunaan <span class="text-danger">*</span></label>
                            <input type="text" name="purpose" id="purpose"
                                class="form-control @error('purpose') is-invalid @enderror"
                                value="{{ old('purpose') }}" placeholder="Contoh: Pemupukan TM-1" required>
                            @error('purpose')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="notes">Catatan</label>
                            <textarea name="notes" id="notes" rows="3"
                                class="form-control @error('notes') is-invalid @enderror"
                                placeholder="Nama mandor / penerima di lapangan, dll.">{{ old('notes') }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rincian barang --}}
            <div class="col-lg-8">
                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Rincian Barang Dikeluarkan</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-danger btn-sm" id="btn-add-item">
                                <i class="fas fa-plus mr-1"></i> Tambah Barang
                            </button>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover" id="table-items">
                            <thead>
                                <tr>
                                    <th style="min-width: 260px;">Produk</th>
                                    <th style="width: 120px;" class="text-right">Stok</th>
                                    <th style="width: 170px;">Qty</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="text-right font-weight-bold">Total</td>
                                    <td colspan="2" class="font-weight-bold" id="total-qty">0,00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('stock-outs.index') }}" class="btn btn-default">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-danger float-right" id="btn-submit">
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

        function productOptions(selectedId) {
            let html = '<option value=""></option>';
            products.forEach(p => {
                const uom = p.uom ? p.uom.code : '';
                html += `<option value="${p.id}" data-uom="${uom}" data-stock="${p.current_stock}" ${p.id == selectedId ? 'selected' : ''}>[${p.sku}] ${p.name}</option>`;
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
                    <td class="text-right align-middle stock-cell text-muted">-</td>
                    <td>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0.01" name="items[${i}][qty]"
                                class="form-control text-right input-qty" value="${item.qty ?? ''}" placeholder="0" required>
                            <div class="input-group-append"><span class="input-group-text uom-label">-</span></div>
                        </div>
                        <small class="text-danger qty-warning d-none"></small>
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
            syncRow(row);
        }

        // Total qty per produk dari semua baris, supaya produk yang sama di beberapa baris tetap dicek terhadap stok.
        function usedByProduct() {
            const used = {};
            $('#table-items tbody tr').each(function () {
                const pid = $(this).find('.select-product').val();
                if (!pid) return;
                used[pid] = (used[pid] || 0) + (parseFloat($(this).find('.input-qty').val()) || 0);
            });
            return used;
        }

        function syncRow(row) {
            const opt = row.find('.select-product option:selected');
            row.find('.uom-label').text(opt.data('uom') || '-');
            row.find('.stock-cell').text(opt.val() ? fmt(opt.data('stock')) : '-');
            validateAll();
        }

        function validateAll() {
            const used = usedByProduct();
            let total = 0, hasError = false;

            $('#table-items tbody tr').each(function () {
                const row = $(this);
                const opt = row.find('.select-product option:selected');
                const qty = parseFloat(row.find('.input-qty').val()) || 0;
                const warning = row.find('.qty-warning');
                total += qty;

                const over = opt.val() && used[opt.val()] > parseFloat(opt.data('stock'));
                row.find('.input-qty').toggleClass('is-invalid', !!over);
                warning.toggleClass('d-none', !over)
                    .text(over ? `Melebihi stok (${fmt(opt.data('stock'))})` : '');
                if (over) hasError = true;
            });

            $('#total-qty').text(fmt(total));
            $('#btn-submit').prop('disabled', hasError);
        }

        $(function () {
            $('#block_id').select2({ theme: 'bootstrap4', width: '100%', allowClear: true });

            const initial = Object.values(oldItems);
            initial.length ? initial.forEach(addRow) : addRow();

            $('#btn-add-item').on('click', () => addRow());

            $('#table-items')
                .on('change', '.select-product', function () { syncRow($(this).closest('tr')); })
                .on('input', '.input-qty', validateAll)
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
                    validateAll();
                });
        });
    </script>
@endpush
