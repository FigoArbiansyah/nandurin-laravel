@extends('layouts.main')

@section('title', 'Tambah Blok Lahan')

@section('content')
    <div class="max-w-2xl mx-auto space-y-6">

        <!-- Header Section -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Blok Lahan Baru</h1>
                <p class="text-xs text-slate-500 mt-1 font-medium">Daftarkan blok perkebunan baru beserta divisi afdeling dan
                    luasannya.</p>
            </div>
            <a href="{{ route('blocks.index') }}"
                class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
                <i class="fas fa-arrow-left mr-1.5"></i> Kembali
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)]">
            <form action="{{ route('blocks.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Nama Blok -->
                <div>
                    <label for="name" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                        Nama Blok <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        placeholder="Contoh: Blok A-01" required
                        class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('name') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                    @error('name')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Afdeling / Divisi -->
                    <div>
                        <label for="division" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                            Afdeling / Divisi <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="division" id="division" value="{{ old('division') }}"
                            placeholder="Contoh: Afdeling I (Utara)" required
                            class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('division') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                        @error('division')
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Luas Area (Ha) -->
                    <div>
                        <label for="area_ha" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                            Luas Area (Hektar) <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.01" min="0.01" name="area_ha" id="area_ha"
                                value="{{ old('area_ha') }}" placeholder="0.00" required
                                class="w-full pl-4 pr-12 py-2.5 rounded-2xl bg-slate-50 border @error('area_ha') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                            <span class="absolute right-4 top-2.5 text-xs font-bold text-slate-400">Ha</span>
                        </div>
                        @error('area_ha')
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Jenis Tanaman -->
                <div>
                    <label for="crop_type" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                        Jenis Tanaman / Komoditas <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="crop_type" id="crop_type" value="{{ old('crop_type') }}"
                        placeholder="Contoh: Kelapa Sawit (TM-3)" required
                        class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('crop_type') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                    @error('crop_type')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('blocks.index') }}"
                        class="px-5 py-2.5 rounded-full text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shadow-sm transition-all hover:scale-[1.02]">
                        <i class="fas fa-save mr-1.5 text-lime-400"></i> Simpan Blok
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
