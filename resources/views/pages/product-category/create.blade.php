@extends('layouts.main')

@section('title', 'Tambah Kategori Produk')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Kategori Produk</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">Buat klasifikasi kelompok pupuk, obat-obatan, atau sarana kebun.</p>
        </div>
        <a href="{{ route('product-categories.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
            <i class="fas fa-arrow-left mr-1.5"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)]">
        <form action="{{ route('product-categories.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Nama Kategori -->
            <div>
                <label for="name" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                    Nama Kategori <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Pupuk Organik & Kompos" required
                       class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('name') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                @error('name')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                    Deskripsi Kategori
                </label>
                <textarea name="description" id="description" rows="3" placeholder="Keterangan cakupan jenis produk..."
                          class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('description') border-rose-300 @else border-slate-200 @enderror text-sm font-medium text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('product-categories.index') }}"
                   class="px-5 py-2.5 rounded-full text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shadow-sm transition-all hover:scale-[1.02]">
                    <i class="fas fa-save mr-1.5 text-lime-400"></i> Simpan Kategori
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
