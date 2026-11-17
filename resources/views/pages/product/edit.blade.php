@extends('layouts.main')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Data Produk</h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">
                Memperbarui <span class="font-bold text-slate-700">{{ $product->sku }}</span> &mdash; {{ $product->name }}
            </p>
        </div>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors self-start sm:self-auto">
            <i class="fas fa-arrow-left mr-1.5"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80">
        <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            @include('pages.product._form', [
                'product' => $product,
                'categories' => $categories,
                'uoms' => $uoms,
                'hasStockTransactions' => $hasStockTransactions,
                'initialConversions' => $product->uomConversions->map(fn ($c) => [
                    'uom_id' => $c->uom_id,
                    'conversion_factor' => rtrim(rtrim((string) $c->conversion_factor, '0'), '.'),
                ])->all(),
            ])

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('products.index') }}"
                   class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 transition-colors">
                    <i class="fas fa-save mr-1.5 text-lime-400"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
