@extends('layouts.main')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Produk Baru</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">Lengkapi spesifikasi pupuk, pestisida, atau sarana produksi.</p>
        </div>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
            <i class="fas fa-arrow-left mr-1.5"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)]">
        <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- SKU -->
                <div>
                    <label for="sku" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                        Kode SKU <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="sku" id="sku" value="{{ old('sku') }}" placeholder="Contoh: PRD-PPK-001" required
                           class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('sku') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 uppercase focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                    @error('sku')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Produk -->
                <div>
                    <label for="name" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                        Nama Produk <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Pupuk NPK Mutiara 16-16-16" required
                           class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('name') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                    @error('name')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kategori -->
                <div>
                    <label for="category_id" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                        Kategori Produk <span class="text-rose-500">*</span>
                    </label>
                    <select name="category_id" id="category_id" required
                            class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('category_id') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Satuan (UOM) -->
                <div>
                    <label for="uom_id" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                        Satuan Satuan (UOM) <span class="text-rose-500">*</span>
                    </label>
                    <select name="uom_id" id="uom_id" required
                            class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('uom_id') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                        <option value="">Pilih Satuan</option>
                        @foreach ($uoms as $uom)
                            <option value="{{ $uom->id }}" {{ old('uom_id') == $uom->id ? 'selected' : '' }}>
                                {{ $uom->code }} - {{ $uom->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('uom_id')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                <!-- Stok Awal -->
                <div>
                    <label for="current_stock" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                        Stok Awal <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" step="0.01" min="0" name="current_stock" id="current_stock" value="{{ old('current_stock', 0) }}" required
                           class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('current_stock') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                    @error('current_stock')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Batas Minimum Stok -->
                <div>
                    <label for="min_stock" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                        Batas Minimum <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" step="0.01" min="0" name="min_stock" id="min_stock" value="{{ old('min_stock', 0) }}" required
                           class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('min_stock') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                    <p class="text-[11px] text-slate-400 mt-1">Peringatan saat stok &le; nilai ini.</p>
                    @error('min_stock')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga Pokok Awal (HPP) -->
                <div>
                    <label for="cost_price" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                        Harga Pokok Awal (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-2.5 text-xs font-bold text-slate-400">Rp</span>
                        <input type="number" step="0.01" min="0" name="cost_price" id="cost_price" value="{{ old('cost_price', 0) }}"
                               class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-slate-50 border @error('cost_price') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">HPP per unit (Moving Average).</p>
                    @error('cost_price')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('products.index') }}"
                   class="px-5 py-2.5 rounded-full text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shadow-sm transition-all hover:scale-[1.02]">
                    <i class="fas fa-save mr-1.5 text-lime-400"></i> Simpan Produk
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
