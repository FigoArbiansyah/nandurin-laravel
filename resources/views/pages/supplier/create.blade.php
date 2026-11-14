@extends('layouts.main')

@section('title', 'Tambah Supplier Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Supplier Baru</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">Daftarkan mitra vendor pengadaan pupuk, bibit, atau sarana produksi.</p>
        </div>
        <a href="{{ route('suppliers.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
            <i class="fas fa-arrow-left mr-1.5"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)]">
        <form action="{{ route('suppliers.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Nama Supplier -->
            <div>
                <label for="name" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                    Nama Supplier / Perusahaan <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: PT Pupuk Agro Nusantara" required
                       class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('name') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                @error('name')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Telepon -->
            <div>
                <label for="phone" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                    No. Telepon / WhatsApp
                </label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Contoh: 081234567890"
                       class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('phone') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                @error('phone')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Alamat -->
            <div>
                <label for="address" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                    Alamat Kantor / Gudang
                </label>
                <textarea name="address" id="address" rows="3" placeholder="Alamat lengkap distributor..."
                          class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border @error('address') border-rose-300 @else border-slate-200 @enderror text-sm font-medium text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">{{ old('address') }}</textarea>
                @error('address')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('suppliers.index') }}"
                   class="px-5 py-2.5 rounded-full text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shadow-sm transition-all hover:scale-[1.02]">
                    <i class="fas fa-save mr-1.5 text-lime-400"></i> Simpan Supplier
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
