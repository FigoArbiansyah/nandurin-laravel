@php
    $conversionRows = old('uom_conversions', $initialConversions ?? []);
    if (! is_array($conversionRows)) {
        $conversionRows = [];
    }
@endphp

<div class="pt-4 border-t border-slate-100 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Satuan Alternatif & Konversi (Opsional)</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Tentukan satuan lain untuk transaksi masuk/keluar, relatif terhadap Satuan Dasar (<span id="base-uom-hint" class="font-bold text-slate-800">-</span>).
            </p>
        </div>
        <button type="button" id="btn-add-conversion"
                class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-800 hover:bg-slate-200 transition-colors self-start sm:self-auto">
            <i class="fas fa-plus mr-1.5 text-lime-600"></i> Tambah Konversi
        </button>
    </div>

    @if ($errors->has('uom_conversions.*'))
        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200/80 text-xs text-rose-700 space-y-0.5">
            @foreach ($errors->get('uom_conversions.*') as $messages)
                @foreach ($messages as $message)
                    <p><i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                @endforeach
            @endforeach
        </div>
    @endif

    <div id="conversions-empty" class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-slate-500">
        Belum ada satuan alternatif. Produk hanya akan menggunakan satuan dasar saat transaksi.
    </div>

    <div id="conversions-list" class="space-y-2.5"></div>
</div>

@push('scripts')
<script>
    (function () {
        const allUoms = @json($uoms->map(fn ($u) => ['id' => $u->id, 'code' => $u->code, 'name' => $u->name])->values());
        const initialConversions = @json(array_values($conversionRows));
        let convIndex = 0;

        function getBaseUomCode() {
            const selectedId = $('#uom_id').val();
            const found = allUoms.find(u => String(u.id) === String(selectedId));
            return found ? found.code : 'SATUAN DASAR';
        }

        function uomOptionsHtml(selectedId) {
            const baseId = $('#uom_id').val();
            let html = '<option value="">Pilih Satuan Alternatif</option>';
            allUoms.forEach(u => {
                if (String(u.id) === String(baseId)) {
                    return;
                }
                const selected = String(u.id) === String(selectedId) ? 'selected' : '';
                html += `<option value="${u.id}" data-code="${u.code}" ${selected}>${u.code} - ${u.name}</option>`;
            });
            return html;
        }

        function updateConversionHints() {
            const baseCode = getBaseUomCode();
            $('#base-uom-hint').text(baseCode);

            const hasRows = $('#conversions-list .conversion-row').length > 0;
            $('#conversions-empty').toggleClass('hidden', hasRows);

            $('#conversions-list .conversion-row').each(function () {
                const row = $(this);
                const altCode = row.find('.conv-uom option:selected').data('code') || 'ALT';
                const factorVal = row.find('.conv-factor').val();
                const factorDisplay = factorVal ? Number(factorVal).toLocaleString('id-ID', { maximumFractionDigits: 6 }) : '?';
                row.find('.conv-preview').text(`1 ${altCode} = ${factorDisplay} ${baseCode}`);
            });
        }

        function addConversionRow(data = {}) {
            const idx = convIndex++;
            const row = $(`
                <div class="conversion-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-center p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="sm:col-span-5">
                        <label class="text-[11px] font-bold text-slate-600 mb-1 block">Satuan Alternatif</label>
                        <select name="uom_conversions[${idx}][uom_id]" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-900 conv-uom" required>
                            ${uomOptionsHtml(data.uom_id ?? '')}
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="text-[11px] font-bold text-slate-600 mb-1 block">Faktor ke Dasar</label>
                        <input type="number" step="0.000001" min="0.000001" name="uom_conversions[${idx}][conversion_factor]"
                               value="${data.conversion_factor ?? ''}" placeholder="Misal: 50 atau 0.02"
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-900 conv-factor" required>
                    </div>
                    <div class="sm:col-span-3 flex items-center sm:pt-5">
                        <span class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-[11px] font-bold text-slate-700 conv-preview w-full text-center">
                            1 ALT = ? ${getBaseUomCode()}
                        </span>
                    </div>
                    <div class="sm:col-span-1 flex justify-end sm:pt-5">
                        <button type="button" class="w-8 h-8 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors btn-remove-conversion" title="Hapus konversi">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    </div>
                </div>
            `);

            $('#conversions-list').append(row);
            updateConversionHints();
        }

        $(function () {
            initialConversions.forEach(addConversionRow);
            updateConversionHints();

            $('#btn-add-conversion').on('click', function () {
                addConversionRow();
            });

            $('#uom_id').on('change', function () {
                $('#conversions-list .conv-uom').each(function () {
                    const current = $(this).val();
                    const baseId = $('#uom_id').val();
                    $(this).html(uomOptionsHtml(String(current) === String(baseId) ? '' : current));
                });
                updateConversionHints();
            });

            $('#conversions-list')
                .on('change', '.conv-uom', updateConversionHints)
                .on('input', '.conv-factor', updateConversionHints)
                .on('click', '.btn-remove-conversion', function () {
                    $(this).closest('.conversion-row').remove();
                    updateConversionHints();
                });
        });
    })();
</script>
@endpush
