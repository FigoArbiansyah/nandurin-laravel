@extends('layouts.main')

@section('title', 'Catat Stok Masuk')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Catat Stok Masuk (Penerimaan)</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">Input penerimaan faktur pengadaan saprotan dan hitung harga pokok otomatis.</p>
        </div>
        <a href="{{ route('stock-ins.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors self-start sm:self-auto">
            <i class="fas fa-arrow-left mr-1.5"></i> Kembali
        </a>
    </div>

    <!-- Error Alert -->
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-900">
            <div class="flex items-center gap-2.5 mb-1.5">
                <i class="fas fa-exclamation-triangle text-rose-600 text-sm"></i>
                <h2 class="text-xs font-bold text-rose-900">Periksa kembali isian form</h2>
            </div>
            <ul class="text-xs list-disc list-inside space-y-0.5 text-rose-700 pl-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('stock-ins.store') }}" method="POST" id="form-stock-in" class="space-y-6">
        @csrf

        <!-- Card 1: Informasi Dokumen -->
        <section class="bg-white rounded-2xl p-6 border border-slate-200/80 space-y-5">
            <div class="pb-3 border-b border-slate-100">
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-file-invoice text-lime-600"></i> Informasi Dokumen
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- No Dokumen -->
                <div>
                    <label for="doc_no" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        No. Dokumen <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="doc_no" id="doc_no" value="{{ old('doc_no', $defaultDocNo) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border @error('doc_no') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    @error('doc_no')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Supplier -->
                <div>
                    <label for="supplier_id" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Mitra Supplier <span class="text-rose-500">*</span>
                    </label>
                    <select name="supplier_id" id="supplier_id" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border @error('supplier_id') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                        <option value="">Pilih Supplier</option>
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}" @selected(old('supplier_id') == $sup->id)>
                                {{ $sup->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Penerimaan -->
                <div>
                    <label for="date" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Tanggal Penerimaan <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border @error('date') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    @error('date')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Catatan -->
            <div>
                <label for="notes" class="text-xs font-bold text-slate-700 mb-1.5 block">
                    Catatan Penerimaan
                </label>
                <textarea name="notes" id="notes" rows="2" placeholder="No. PO / surat jalan, kondisi barang..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">{{ old('notes') }}</textarea>
            </div>
        </section>

        <!-- Card 2: Rincian Barang Diterima -->
        <section class="bg-white rounded-2xl p-6 border border-slate-200/80 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-boxes text-lime-600"></i> Rincian Barang &amp; Harga Beli
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Harga beli otomatis dikonversi ke satuan dasar saat menghitung HPP rata-rata.</p>
                </div>
                <button type="button" id="btn-add-item"
                        class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-950 text-white hover:bg-slate-800 transition-colors self-start sm:self-auto">
                    <i class="fas fa-plus mr-1.5 text-lime-400"></i> Tambah Baris
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm" id="table-items">
                    <thead>
                        <tr class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-3 rounded-l-xl" style="min-width: 240px;">Produk</th>
                            <th class="py-3 px-3" style="width: 135px;">Satuan</th>
                            <th class="py-3 px-3 text-right" style="width: 130px;">Kuantitas</th>
                            <th class="py-3 px-3 text-right" style="width: 175px;">Harga Beli Satuan</th>
                            <th class="py-3 px-3 text-right" style="width: 150px;">Subtotal</th>
                            <th class="py-3 px-3" style="width: 145px;">Kedaluwarsa</th>
                            <th class="py-3 px-2 rounded-r-xl" style="width: 44px;"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100"></tbody>
                    <tfoot>
                        <tr class="border-t-2 border-slate-100 font-bold text-slate-900">
                            <td colspan="2" class="py-4 px-3 text-right text-xs font-semibold text-slate-500">Total Kuantitas:</td>
                            <td class="py-4 px-3 text-right font-extrabold text-slate-900 tabular-nums" id="total-qty">0,00</td>
                            <td class="py-4 px-3 text-right text-xs font-semibold text-slate-500">Total Nilai Faktur:</td>
                            <td class="py-4 px-3 text-right text-base font-extrabold text-emerald-700 tabular-nums" id="total-amount">Rp 0</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Footer Action Buttons -->
            <div class="pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('stock-ins.index') }}"
                   class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 transition-colors">
                    <i class="fas fa-check-circle mr-1.5 text-lime-400"></i> Simpan Transaksi Stok Masuk
                </button>
            </div>
        </section>

    </form>

</div>
@endsection

@push('scripts')
<script>
    const products = @json($products);
    const oldItems = @json(old('items', []));
    let rowIndex = 0;

    const fmt = n => Number(n).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const fmtRp = n => 'Rp ' + Number(n).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function findProduct(productId) {
        return products.find(p => String(p.id) === String(productId)) || null;
    }

    function productOptions(selectedId) {
        let html = '<option value="">Pilih Produk</option>';
        products.forEach(p => {
            const sku = escapeHtml(p.sku);
            const name = escapeHtml(p.name);
            html += `<option value="${p.id}" ${p.id == selectedId ? 'selected' : ''}>[${sku}] ${name}</option>`;
        });
        return html;
    }

    function uomOptions(product, selectedUomId) {
        if (!product || !product.available_uoms || !product.available_uoms.length) {
            return '<option value="">-</option>';
        }
        const targetId = selectedUomId || product.uom_id;
        return product.available_uoms.map(u => {
            const code = escapeHtml(u.code);
            return `<option value="${u.id}" data-factor="${u.factor}" data-code="${code}" data-base="${u.is_base ? 1 : 0}" ${String(u.id) === String(targetId) ? 'selected' : ''}>${code}${u.is_base ? ' (Dasar)' : ''}</option>`;
        }).join('');
    }

    function addRow(item = {}) {
        const i = rowIndex++;
        const row = $(`
            <tr data-row="${i}" class="hover:bg-slate-50/60 transition-colors align-top">
                <td class="py-2.5 px-3">
                    <select name="items[${i}][product_id]" aria-label="Pilih produk" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 select-product" required>
                        ${productOptions(item.product_id)}
                    </select>
                </td>
                <td class="py-2.5 px-3">
                    <select name="items[${i}][uom_id]" aria-label="Pilih satuan" class="w-full px-2.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 select-uom" required>
                        <option value="">-</option>
                    </select>
                </td>
                <td class="py-2.5 px-3">
                    <input type="number" step="0.01" min="0.01" name="items[${i}][qty]" aria-label="Kuantitas masuk"
                        class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 text-right tabular-nums focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 input-qty" value="${escapeHtml(item.qty ?? '')}" placeholder="0" required>
                    <span class="text-[11px] text-slate-500 font-semibold base-qty-hint hidden block mt-1 text-right"></span>
                </td>
                <td class="py-2.5 px-3">
                    <div class="relative flex items-center">
                        <span class="absolute left-3 text-[11px] font-bold text-slate-400 pointer-events-none">Rp</span>
                        <input type="number" step="0.01" min="0" name="items[${i}][unit_price]" aria-label="Harga beli satuan"
                            class="w-full pl-8 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 text-right tabular-nums focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 input-price" value="${escapeHtml(item.unit_price ?? '')}" placeholder="0" required>
                    </div>
                </td>
                <td class="py-4 px-3 text-right font-extrabold text-slate-900 subtotal-cell text-xs tabular-nums">
                    Rp 0
                </td>
                <td class="py-2.5 px-3">
                    <input type="date" name="items[${i}][expiry_date]" aria-label="Tanggal kedaluwarsa" class="w-full px-2.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-700 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900" value="${escapeHtml(item.expiry_date ?? '')}">
                </td>
                <td class="py-2.5 px-2 text-center">
                    <button type="button" aria-label="Hapus baris" class="w-8 h-8 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors btn-remove" title="Hapus">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </td>
            </tr>
        `);
        $('#table-items tbody').append(row);

        const product = findProduct(item.product_id);
        if (product) {
            row.find('.select-uom').html(uomOptions(product, item.uom_id));
        }

        if (item.unit_price !== undefined && item.unit_price !== null && item.unit_price !== '') {
            row.find('.input-price').data('user-edited', true);
        }

        syncRow(row, false);
    }

    function syncRow(row, autoPrice = true) {
        const product = findProduct(row.find('.select-product').val());
        const uomOpt = row.find('.select-uom option:selected');
        const factor = parseFloat(uomOpt.data('factor')) || 1;
        const isBase = String(uomOpt.data('base')) === '1';
        const baseCode = product && product.uom ? product.uom.code : '';

        const priceInput = row.find('.input-price');
        if (autoPrice && product && !priceInput.data('user-edited')) {
            const baseLastPrice = parseFloat(product.last_purchase_price || product.cost_price || 0);
            priceInput.val(baseLastPrice > 0 ? Math.round(baseLastPrice * factor * 100) / 100 : '');
        }

        const qty = parseFloat(row.find('.input-qty').val()) || 0;
        const hint = row.find('.base-qty-hint');
        if (product && !isBase && qty > 0) {
            hint.text(`= ${fmt(qty * factor)} ${baseCode}`).removeClass('hidden');
        } else {
            hint.text('').addClass('hidden');
        }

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
        const initial = Object.values(oldItems);
        initial.length ? initial.forEach(addRow) : addRow();

        $('#btn-add-item').on('click', () => addRow());

        $('#table-items')
            .on('change', '.select-product', function () {
                const row = $(this).closest('tr');
                const product = findProduct($(this).val());
                row.find('.select-uom').html(uomOptions(product, null));
                row.find('.input-price').data('user-edited', false);
                syncRow(row, true);
            })
            .on('change', '.select-uom', function () {
                syncRow($(this).closest('tr'), true);
            })
            .on('input', '.input-price', function () {
                $(this).data('user-edited', true);
                syncRow($(this).closest('tr'), false);
            })
            .on('input', '.input-qty', function () {
                syncRow($(this).closest('tr'), false);
            })
            .on('click', '.btn-remove', function () {
                if ($('#table-items tbody tr').length <= 1) {
                    showInfoModal('Informasi', 'Minimal harus ada satu barang.');
                    return;
                }
                $(this).closest('tr').remove();
                updateTotal();
            });
    });
</script>
@endpush
