@extends('layouts.main')

@section('title', 'Edit Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2 col-12">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Produk</h3>
                </div>

                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="sku">Kode SKU <span class="text-danger">*</span></label>
                                <input type="text" name="sku" id="sku"
                                    class="form-control text-uppercase @error('sku') is-invalid @enderror"
                                    value="{{ old('sku', $product->sku) }}" placeholder="Contoh: PRD-PPK-001" required>
                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="name">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $product->name) }}" placeholder="Contoh: Pupuk Urea Pusri 50kg" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="category_id">Kategori Produk <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id"
                                    class="form-control @error('category_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="uom_id">Satuan (UOM) <span class="text-danger">*</span></label>
                                <select name="uom_id" id="uom_id"
                                    class="form-control @error('uom_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Satuan --</option>
                                    @foreach ($uoms as $uom)
                                        <option value="{{ $uom->id }}" {{ old('uom_id', $product->uom_id) == $uom->id ? 'selected' : '' }}>
                                            {{ $uom->code }} - {{ $uom->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('uom_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="current_stock">Stok Saat Ini <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="current_stock" id="current_stock"
                                    class="form-control @error('current_stock') is-invalid @enderror"
                                    value="{{ old('current_stock', $product->current_stock) }}" placeholder="0" required>
                                @error('current_stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="min_stock">Batas Minimum Stok <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="min_stock" id="min_stock"
                                    class="form-control @error('min_stock') is-invalid @enderror"
                                    value="{{ old('min_stock', $product->min_stock) }}" placeholder="0" required>
                                <small class="form-text text-muted">Memicu peringatan jika stok &le; nilai ini.</small>
                                @error('min_stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="cost_price">Harga Pokok (HPP) (Rp)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="cost_price" id="cost_price"
                                        class="form-control @error('cost_price') is-invalid @enderror"
                                        value="{{ old('cost_price', $product->cost_price) }}" placeholder="0">
                                </div>
                                <small class="form-text text-muted">HPP rata-rata berjalan (Weighted Moving Average).</small>
                                @error('cost_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-end" style="gap: 4px;">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="fas fa-save mr-1"></i> Update Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

