@extends('layouts.main')

@section('title', 'Catat Stok Keluar')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Catat Pengeluaran Stok (Pemakaian Lahan)</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">Alokasi saprotan dan pupuk ke blok perkebunan serta snapshot HPP pemakaian.</p>
        </div>
        <a href="{{ route('stock-outs.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors self-start sm:self-auto">
            <i class="fas fa-arrow-left mr-1.5"></i> Kembali
        </a>
    </div>

    <!-- Error Alert -->
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-900">
            <div class="flex items-center gap-2.5 mb-1.5">
                <i class="fas fa-exclamation-triangle text-rose-600 text-sm"></i>
                <h2 class="text-xs font-bold text-rose-900">Periksa isian form</h2>
            </div>
            <ul class="text-xs list-disc list-inside space-y-0.5 text-rose-700 pl-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('stock-outs.store') }}" method="POST" id="form-stock-out" class="space-y-6">
        @csrf

        <!-- Card 1: Dokumen Pengeluaran -->
        <section class="bg-white rounded-2xl p-6 border border-slate-200/80 space-y-5">
            <div class="pb-3 border-b border-slate-100">
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-file-signature text-rose-600"></i> Dokumen Pengeluaran
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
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

                <!-- Blok Tujuan -->
                <div>
                    <label for="block_id" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Blok Lahan Tujuan <span class="text-rose-500">*</span>
                    </label>
                    <select name="block_id" id="block_id" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border @error('block_id') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                        <option value="">Pilih Blok Lahan</option>
                        @foreach ($blocks as $blk)
                            <option value="{{ $blk->id }}" @selected(old('block_id') == $blk->id)>
                                {{ $blk->name }} ({{ $blk->division }}) - {{ $blk->crop_type }}
                            </option>
                        @endforeach
                    </select>
                    @error('block_id')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Pengeluaran -->
                <div>
                    <label for="date" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Tanggal Pengeluaran <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border @error('date') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    @error('date')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tujuan Penggunaan -->
                <div>
                    <label for="purpose" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Tujuan Penggunaan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="purpose" id="purpose" value="{{ old('purpose') }}"
                           placeholder="Contoh: Pemupukan TM-1 Blok B" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border @error('purpose') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    @error('purpose')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Catatan -->
            <div>
                <label for="notes" class="text-xs font-bold text-slate-700 mb-1.5 block">
                    Catatan / Mandor Lapangan
                </label>
                <textarea name="notes" id="notes" rows="2" placeholder="Nama mandor / penerima di kebun..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">{{ old('notes') }}</textarea>
            </div>
        </section>

        <!-- Card 2: Rincian Barang Dikeluarkan -->
        <section class="bg-white rounded-2xl p-6 border border-slate-200/80 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-boxes text-rose-600"></i> Rincian Barang &amp; Estimasi HPP
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pengeluaran divalidasi terhadap sisa stok gudang dalam satuan dasar.</p>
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
                            <th class="py-3 px-3 text-right" style="width: 120px;">Sisa Stok</th>
                            <th class="py-3 px-3" style="width: 135px;">Satuan</th>
                            <th class="py-3 px-3 text-right" style="width: 145px;">Qty Keluar</th>
                            <th class="py-3 px-3 text-right" style="width: 135px;">HPP Unit</th>
                            <th class="py-3 px-3 text-right" style="width: 150px;">Subtotal Biaya</th>
                            <th class="py-3 px-2 rounded-r-xl" style="width: 44px;"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100"></tbody>
                    <tfoot>
                        <tr class="border-t-2 border-slate-100 font-bold text-slate-900">
                            <td colspan="3" class="py-4 px-3 text-right text-xs font-semibold text-slate-500">Total Kuantitas:</td>
                            <td class="py-4 px-3 text-right font-extrabold text-slate-900 tabular-nums" id="total-qty">0,00</td>
                            <td class="py-4 px-3 text-right text-xs font-semibold text-slate-500">Estimasi Biaya Lahan:</td>
                            <td class="py-4 px-3 text-right text-base font-extrabold text-rose-600 tabular-nums" id="total-cost">Rp 0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Footer Action Buttons -->
            <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p id="stock-over-notice" class="hidden text-xs font-semibold text-rose-600">
                    <i class="fas fa-exclamation-circle mr-1"></i> Periksa kuantitas yang melebihi sisa stok tersedia.
                </p>
                <div class="flex items-center justify-end gap-3 sm:ml-auto">
                    <a href="{{ route('stock-outs.index') }}"
                       class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                        Batal
                    </a>
                    <button type="submit" id="btn-submit"
                            class="px-6 py-2.5 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 transition-colors">
                        <i class="fas fa-check-circle mr-1.5 text-lime-400"></i> Simpan Transaksi Stok Keluar
                    </button>
                </div>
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
                <td class="py-4 px-3 text-right text-xs font-bold text-slate-600 tabular-nums stock-cell">
                    -
                </td>
                <td class="py-2.5 px-3">
                    <select name="items[${i}][uom_id]" aria-label="Pilih satuan" class="w-full px-2.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 select-uom" required>
                        <option value="">-</option>
                    </select>
                </td>
                <td class="py-2.5 px-3">
                    <input type="number" step="0.01" min="0.01" name="items[${i}][qty]" aria-label="Kuantitas keluar"
                        class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 text-right tabular-nums focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 input-qty" value="${escapeHtml(item.qty ?? '')}" placeholder="0" required>
                    <span class="text-[11px] text-slate-500 font-semibold base-qty-hint hidden block mt-1 text-right"></span>
                    <span class="text-[11px] text-rose-600 font-bold qty-warning hidden block mt-1 text-right"></span>
                </td>
                <td class="py-4 px-3 text-right text-xs font-semibold text-slate-500 tabular-nums cost-cell">
                    Rp 0
                </td>
                <td class="py-4 px-3 text-right font-extrabold text-slate-900 subtotal-cost-cell text-xs tabular-nums">
                    Rp 0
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

        syncRow(row);
    }

    function usedBaseByProduct() {
        const used = {};
        $('#table-items tbody tr').each(function () {
            const pid = $(this).find('.select-product').val();
            if (!pid) return;
            const factor = parseFloat($(this).find('.select-uom option:selected').data('factor')) || 1;
            const qty = parseFloat($(this).find('.input-qty').val()) || 0;
            used[pid] = (used[pid] || 0) + (qty * factor);
        });
        return used;
    }

    function syncRow(row) {
        const product = findProduct(row.find('.select-product').val());
        const uomOpt = row.find('.select-uom option:selected');
        const factor = parseFloat(uomOpt.data('factor')) || 1;
        const baseCode = product && product.uom ? product.uom.code : '';
        const baseCost = product ? (parseFloat(product.cost_price) || 0) : 0;
        const stock = product ? (parseFloat(product.current_stock) || 0) : 0;

        row.find('.stock-cell').text(product ? `${fmt(stock)} ${baseCode}` : '-');
        row.find('.cost-cell').text(product ? fmtRp(baseCost * factor) : 'Rp 0');

        validateAll();
    }

    function validateAll() {
        const used = usedBaseByProduct();
        let totalQty = 0;
        let totalCost = 0;
        let hasError = false;

        $('#table-items tbody tr').each(function () {
            const row = $(this);
            const product = findProduct(row.find('.select-product').val());
            const uomOpt = row.find('.select-uom option:selected');
            const factor = parseFloat(uomOpt.data('factor')) || 1;
            const isBase = String(uomOpt.data('base')) === '1';
            const baseCode = product && product.uom ? product.uom.code : '';

            const qty = parseFloat(row.find('.input-qty').val()) || 0;
            const baseQty = qty * factor;
            const baseCost = product ? (parseFloat(product.cost_price) || 0) : 0;
            const subtotal = baseQty * baseCost;

            row.find('.cost-cell').text(product ? fmtRp(baseCost * factor) : 'Rp 0');
            row.find('.subtotal-cost-cell').text(fmtRp(subtotal));

            const hint = row.find('.base-qty-hint');
            if (product && !isBase && qty > 0) {
                hint.text(`= ${fmt(baseQty)} ${baseCode}`).removeClass('hidden');
            } else {
                hint.text('').addClass('hidden');
            }

            const warning = row.find('.qty-warning');
            totalQty += qty;
            totalCost += subtotal;

            const stock = product ? (parseFloat(product.current_stock) || 0) : 0;
            const over = product && Math.round(used[product.id] * 10000) > Math.round(stock * 10000);
            row.find('.input-qty').toggleClass('border-rose-400 bg-rose-50/30', !!over);
            warning.toggleClass('hidden', !over)
                .text(over ? `Melebihi stok (${fmt(stock)} ${baseCode})` : '');
            if (over) hasError = true;
        });

        $('#total-qty').text(fmt(totalQty));
        $('#total-cost').text(fmtRp(totalCost));
        $('#stock-over-notice').toggleClass('hidden', !hasError);
        $('#btn-submit').prop('disabled', hasError).toggleClass('opacity-50 cursor-not-allowed', hasError);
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
                syncRow(row);
            })
            .on('change', '.select-uom', function () {
                syncRow($(this).closest('tr'));
            })
            .on('input', '.input-qty', validateAll)
            .on('click', '.btn-remove', function () {
                if ($('#table-items tbody tr').length <= 1) {
                    showInfoModal('Informasi', 'Minimal harus ada satu barang.');
                    return;
                }
                $(this).closest('tr').remove();
                validateAll();
            });
    });
</script>
@endpush
