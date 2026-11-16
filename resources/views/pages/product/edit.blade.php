@extends('layouts.main')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Data Produk</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">Perbarui informasi SKU, kategori, stok, atau HPP rata-rata.</p>
        </div>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
            <i class="fas fa-arrow-left mr-1.5"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80">
        <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- SKU -->
                <div>
                    <label for="sku" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Kode SKU <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border @error('sku') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 uppercase focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    @error('sku')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Produk -->
                <div>
                    <label for="name" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Nama Produk <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border @error('name') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    @error('name')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kategori -->
                <div>
                    <label for="category_id" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Kategori Produk <span class="text-rose-500">*</span>
                    </label>
                    <select name="category_id" id="category_id" required
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border @error('category_id') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Satuan Dasar (Base UOM) -->
                <div>
                    <label for="{{ $hasStockTransactions ? 'uom_id_display' : 'uom_id' }}" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Satuan Dasar (Base UOM) <span class="text-rose-500">*</span>
                    </label>
                    @if ($hasStockTransactions)
                        <input type="hidden" name="uom_id" id="uom_id" value="{{ $product->uom_id }}">
                        <select id="uom_id_display" disabled
                                class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-semibold text-slate-500 cursor-not-allowed">
                            @foreach ($uoms as $uom)
                                <option value="{{ $uom->id }}" {{ $product->uom_id == $uom->id ? 'selected' : '' }}>
                                    {{ $uom->code }} - {{ $uom->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-amber-600 mt-1 font-medium">
                            <i class="fas fa-lock mr-1"></i> Satuan dasar terkunci karena produk sudah memiliki riwayat transaksi stok.
                        </p>
                    @else
                        <select name="uom_id" id="uom_id" required
                                class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border @error('uom_id') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                            @foreach ($uoms as $uom)
                                <option value="{{ $uom->id }}" {{ old('uom_id', $product->uom_id) == $uom->id ? 'selected' : '' }}>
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                <!-- Stok Saat Ini -->
                <div>
                    <label for="{{ $hasStockTransactions ? 'current_stock_display' : 'current_stock' }}" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Stok Saat Ini <span class="text-rose-500">*</span>
                    </label>
                    @if ($hasStockTransactions)
                        <input type="hidden" name="current_stock" id="current_stock" value="{{ $product->current_stock }}">
                        <input type="number" step="0.0001" id="current_stock_display" value="{{ $product->current_stock }}" disabled
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-semibold text-slate-500 cursor-not-allowed">
                        <p class="text-[11px] text-amber-600 mt-1 font-medium">
                            <i class="fas fa-lock mr-1"></i> Stok terkunci karena sudah memiliki riwayat transaksi.
                        </p>
                    @else
                        <input type="number" step="0.0001" min="0" name="current_stock" id="current_stock" value="{{ old('current_stock', $product->current_stock) }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border @error('current_stock') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    @endif
                    @error('current_stock')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Batas Minimum Stok -->
                <div>
                    <label for="min_stock" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Batas Minimum <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" step="0.01" min="0" name="min_stock" id="min_stock" value="{{ old('min_stock', $product->min_stock) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border @error('min_stock') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    <p class="text-[11px] text-slate-400 mt-1">Peringatan saat stok &le; nilai ini.</p>
                    @error('min_stock')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga Pokok (HPP) -->
                <div>
                    <label for="cost_price" class="text-xs font-bold text-slate-700 mb-1.5 block">
                        Harga Pokok (HPP) (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-2.5 text-xs font-bold text-slate-400">Rp</span>
                        <input type="number" step="0.01" min="0" name="cost_price" id="cost_price" value="{{ old('cost_price', $product->cost_price) }}"
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border @error('cost_price') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-colors">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Rata-rata bergerak (Moving Average).</p>
                    @error('cost_price')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @include('pages.product._uom-conversions', [
                'uoms' => $uoms,
                'initialConversions' => $product->uomConversions->map(fn ($c) => [
                    'uom_id' => $c->uom_id,
                    'conversion_factor' => rtrim(rtrim((string) $c->conversion_factor, '0'), '.'),
                ])->all(),
            ])

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('products.index') }}"
                   class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shadow-sm transition-colors">
                    <i class="fas fa-save mr-1.5 text-lime-400"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
