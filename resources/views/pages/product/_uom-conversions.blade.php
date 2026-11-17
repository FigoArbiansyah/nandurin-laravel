@php
    $conversionRows = old('uom_conversions', $initialConversions ?? []);
    if (! is_array($conversionRows)) {
        $conversionRows = [];
    }
@endphp

<section class="pt-6 border-t border-slate-100 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Satuan Alternatif & Konversi (Opsional)</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Satuan lain untuk transaksi masuk/keluar, relatif terhadap satuan dasar (<span id="base-uom-hint" class="font-bold text-slate-800">-</span>).
            </p>
        </div>
        <button type="button" id="btn-add-conversion"
                class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-800 hover:bg-slate-200 transition-colors self-start sm:self-auto">
            <i class="fas fa-plus mr-1.5 text-lime-600"></i> Tambah Konversi
        </button>
    </div>

    @if ($errors->has('uom_conversions.*'))
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200/80 text-xs text-rose-700 space-y-1">
            @foreach ($errors->get('uom_conversions.*') as $messages)
                @foreach ($messages as $message)
                    <p><i class="fas fa-exclamation-circle mr-1.5"></i>{{ $message }}</p>
                @endforeach
            @endforeach
        </div>
    @endif

    <div id="conversions-empty" class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-slate-500">
        Belum ada satuan alternatif. Produk hanya menggunakan satuan dasar saat transaksi.
    </div>

    <div id="conversions-list" class="space-y-2.5"></div>
</section>

@push('scripts')
<script>
    (function () {
        const allUoms = @json($uoms->map(fn ($u) => ['id' => $u->id, 'code' => $u->code, 'name' => $u->name])->values());
        const initialConversions = @json(array_values($conversionRows));
        let convIndex = 0;

        function getBaseUomCode() {
            const selectedId = $('#uom_id').val();
            const found = allUoms.find(u => String(u.id) === String(selectedId));
            return found ? found.code : null;
        }

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function uomOptionsHtml(selectedId) {
            const baseId = $('#uom_id').val();
            let html = '<option value="">Pilih Satuan Alternatif</option>';
            allUoms.forEach(u => {
                if (String(u.id) === String(baseId)) {
                    return;
                }
                const selected = String(u.id) === String(selectedId) ? 'selected' : '';
                const code = escapeHtml(u.code);
                const name = escapeHtml(u.name);
                html += `<option value="${u.id}" data-code="${code}" ${selected}>${code} - ${name}</option>`;
            });
            return html;
        }

        function updateConversionHints() {
            const baseCode = getBaseUomCode();
            $('#base-uom-hint').text(baseCode || 'Satuan Dasar');
            $('.base-uom-unit').text(baseCode || '-');

            const hasRows = $('#conversions-list .conversion-row').length > 0;
            $('#conversions-empty').toggleClass('hidden', hasRows);

            $('#conversions-list .conversion-row').each(function () {
                const row = $(this);
                const altCode = row.find('.conv-uom option:selected').data('code');
                const factorVal = row.find('.conv-factor').val();

                if (altCode && factorVal && Number(factorVal) > 0) {
                    const factorDisplay = Number(factorVal).toLocaleString('id-ID', { maximumFractionDigits: 6 });
                    row.find('.conv-preview')
                        .text(`1 ${altCode} = ${factorDisplay} ${baseCode || 'Satuan Dasar'}`)
                        .removeClass('text-slate-400')
                        .addClass('text-slate-800');
                } else {
                    row.find('.conv-preview')
                        .text('Pilih satuan & faktor')
                        .removeClass('text-slate-800')
                        .addClass('text-slate-400');
                }
            });
        }

        function addConversionRow(data = {}) {
            const idx = convIndex++;
            const uomFieldId = `conv-uom-${idx}`;
            const factorFieldId = `conv-factor-${idx}`;
            const factorValue = escapeHtml(data.conversion_factor ?? '');

            const row = $(`
                <div class="conversion-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-center p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="sm:col-span-5">
                        <label for="${uomFieldId}" class="text-[11px] font-bold text-slate-600 mb-1 block">Satuan Alternatif</label>
                        <select id="${uomFieldId}" name="uom_conversions[${idx}][uom_id]" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 conv-uom" required>
                            ${uomOptionsHtml(data.uom_id ?? '')}
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label for="${factorFieldId}" class="text-[11px] font-bold text-slate-600 mb-1 block">Faktor ke Dasar</label>
                        <input id="${factorFieldId}" type="number" step="0.000001" min="0.000001" name="uom_conversions[${idx}][conversion_factor]"
                               value="${factorValue}" placeholder="Misal: 50 atau 0.02"
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 conv-factor" required>
                    </div>
                    <div class="sm:col-span-3 flex items-center sm:pt-5">
                        <span class="px-2.5 py-2 rounded-lg bg-white border border-slate-200 text-[11px] font-bold text-slate-400 conv-preview w-full text-center">
                            Pilih satuan &amp; faktor
                        </span>
                    </div>
                    <div class="sm:col-span-1 flex justify-end sm:pt-5">
                        <button type="button" aria-label="Hapus konversi" class="w-8 h-8 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors btn-remove-conversion" title="Hapus konversi">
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
