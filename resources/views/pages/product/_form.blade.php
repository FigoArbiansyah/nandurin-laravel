@php
    $isEdit = isset($product) && $product !== null;
    $isLocked = $isEdit && ($hasStockTransactions ?? false);
@endphp

<div class="space-y-8">

    {{-- Bagian 1: Identitas Produk --}}
    <section class="space-y-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Identitas Produk</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kode SKU unik, nama barang, dan pengelompokan kategori.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
            {{-- SKU --}}
            <div class="md:col-span-4">
                <label for="sku" class="text-xs font-bold text-slate-700 mb-1.5 block">
                    Kode SKU <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       name="sku"
                       id="sku"
                       value="{{ old('sku', $product?->sku) }}"
                       placeholder="PRD-PPK-001"
                       required
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border @error('sku') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 uppercase tracking-wide focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                @error('sku')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Produk --}}
            <div class="md:col-span-8">
                <label for="name" class="text-xs font-bold text-slate-700 mb-1.5 block">
                    Nama Produk <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name', $product?->name) }}"
                       placeholder="Contoh: Pupuk NPK Mutiara 16-16-16"
                       required
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border @error('name') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                @error('name')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kategori --}}
            <div class="md:col-span-6">
                <label for="category_id" class="text-xs font-bold text-slate-700 mb-1.5 block">
                    Kategori Produk <span class="text-rose-500">*</span>
                </label>
                <select name="category_id"
                        id="category_id"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border @error('category_id') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product?->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Satuan Dasar (Base UOM) --}}
            <div class="md:col-span-6">
                <label for="{{ $isLocked ? 'uom_id_display' : 'uom_id' }}" class="text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                    <span>Satuan Dasar (Base UOM) <span class="text-rose-500">*</span></span>
                    @if ($isLocked)
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700">
                            <i class="fas fa-lock text-[10px]"></i> Terkunci
                        </span>
                    @endif
                </label>
                @if ($isLocked)
                    <input type="hidden" name="uom_id" id="uom_id" value="{{ $product->uom_id }}">
                    <select id="uom_id_display"
                            disabled
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-semibold text-slate-500 cursor-not-allowed">
                        @foreach ($uoms as $uom)
                            <option value="{{ $uom->id }}" {{ $product->uom_id == $uom->id ? 'selected' : '' }}>
                                {{ $uom->code }} - {{ $uom->name }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <select name="uom_id"
                            id="uom_id"
                            required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border @error('uom_id') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                        <option value="">Pilih Satuan</option>
                        @foreach ($uoms as $uom)
                            <option value="{{ $uom->id }}" {{ old('uom_id', $product?->uom_id) == $uom->id ? 'selected' : '' }}>
                                {{ $uom->code }} - {{ $uom->name }}
                            </option>
                        @endforeach
                    </select>
                @endif
                @error('uom_id')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    {{-- Bagian 2: Stok & Harga Pokok --}}
    <section class="pt-6 border-t border-slate-100 space-y-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Stok &amp; Harga Pokok</h2>
            <p class="text-xs text-slate-500 mt-0.5">Nilai persediaan awal, batas peringatan minimum, dan HPP rata-rata.</p>
        </div>

        @if ($isLocked)
            <div class="flex items-start gap-3 p-3.5 rounded-xl bg-amber-50/80 border border-amber-200/80 text-xs text-amber-900">
                <i class="fas fa-lock text-amber-600 mt-0.5 flex-shrink-0"></i>
                <p class="leading-relaxed">
                    <span class="font-bold">Satuan dasar dan stok saat ini dikunci</span> karena produk sudah memiliki riwayat transaksi. Untuk mengubah jumlah stok, gunakan menu transaksi Stok Masuk atau Stok Keluar.
                </p>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            {{-- Stok Awal / Saat Ini --}}
            <div>
                <label for="{{ $isLocked ? 'current_stock_display' : 'current_stock' }}" class="text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                    <span>{{ $isEdit ? 'Stok Saat Ini' : 'Stok Awal' }} <span class="text-rose-500">*</span></span>
                    @if ($isLocked)
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700">
                            <i class="fas fa-lock text-[10px]"></i> Terkunci
                        </span>
                    @endif
                </label>
                <div class="relative">
                    @if ($isLocked)
                        <input type="hidden" name="current_stock" id="current_stock" value="{{ $product->current_stock }}">
                        <input type="number"
                               step="0.0001"
                               id="current_stock_display"
                               value="{{ $product->current_stock }}"
                               disabled
                               class="w-full pl-3.5 pr-16 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-semibold text-slate-500 cursor-not-allowed">
                    @else
                        <input type="number"
                               step="0.0001"
                               min="0"
                               name="current_stock"
                               id="current_stock"
                               value="{{ old('current_stock', $product?->current_stock ?? 0) }}"
                               required
                               class="w-full pl-3.5 pr-16 py-2.5 rounded-xl bg-slate-50 border @error('current_stock') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    @endif
                    <span class="base-uom-unit absolute right-3.5 top-1/2 -translate-y-1/2 text-[11px] font-bold text-slate-400 pointer-events-none">
                        -
                    </span>
                </div>
                @error('current_stock')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Batas Minimum Stok --}}
            <div>
                <label for="min_stock" class="text-xs font-bold text-slate-700 mb-1.5 block">
                    Batas Minimum <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="number"
                           step="0.01"
                           min="0"
                           name="min_stock"
                           id="min_stock"
                           value="{{ old('min_stock', $product?->min_stock ?? 0) }}"
                           required
                           class="w-full pl-3.5 pr-16 py-2.5 rounded-xl bg-slate-50 border @error('min_stock') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    <span class="base-uom-unit absolute right-3.5 top-1/2 -translate-y-1/2 text-[11px] font-bold text-slate-400 pointer-events-none">
                        -
                    </span>
                </div>
                <p class="text-[11px] text-slate-500 mt-1.5">Peringatan aktif saat stok &le; batas ini.</p>
                @error('min_stock')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Harga Pokok (HPP) --}}
            <div>
                <label for="cost_price" class="text-xs font-bold text-slate-700 mb-1.5 block">
                    {{ $isEdit ? 'Harga Pokok (HPP)' : 'Harga Pokok Awal' }}
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 pointer-events-none">Rp</span>
                    <input type="number"
                           step="0.01"
                           min="0"
                           name="cost_price"
                           id="cost_price"
                           value="{{ old('cost_price', $product?->cost_price ?? 0) }}"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-slate-50 border @error('cost_price') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                </div>
                <p class="text-[11px] text-slate-500 mt-1.5">Per satuan dasar (Moving Average).</p>
                @error('cost_price')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    {{-- Bagian 3: Satuan Alternatif & Konversi --}}
    @include('pages.product._uom-conversions', [
        'uoms' => $uoms,
        'initialConversions' => $initialConversions ?? [],
    ])

</div>
