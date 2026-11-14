@extends('layouts.main')

@section('title', 'Tambah Satuan (UOM)')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Satuan (UOM) Baru</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">Definisikan unit pengukuran baru untuk pencatatan stok persediaan.</p>
        </div>
        <a href="{{ route('units-of-measure.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
            <i class="fas fa-arrow-left mr-1.5"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)]">
        <form action="{{ route('units-of-measure.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Kode Satuan -->
            <div>
                <label for="code" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                    Kode Satuan <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="code" id="code" value="{{ old('code') }}" placeholder="Contoh: KG, SAK, LTR, BTL" required
                       class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('code') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 uppercase focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                @error('code')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Satuan -->
            <div>
                <label for="name" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                    Nama Satuan Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Kilogram" required
                       class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('name') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                @error('name')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('units-of-measure.index') }}"
                   class="px-5 py-2.5 rounded-full text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shadow-sm transition-all hover:scale-[1.02]">
                    <i class="fas fa-save mr-1.5 text-lime-400"></i> Simpan Satuan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
