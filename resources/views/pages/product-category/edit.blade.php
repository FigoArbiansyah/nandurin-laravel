@extends('layouts.main')

@section('title', 'Edit Kategori Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('product-categories.index') }}">Kategori Produk</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2 col-12">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Kategori</h3>
                </div>

                <form action="{{ route('product-categories.update', $productCategory) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $productCategory->name) }}" placeholder="Contoh: Pupuk & Nutrisi" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi</label>
                            <textarea name="description" id="description" rows="3"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Masukkan deskripsi kategori produk...">{{ old('description', $productCategory->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-end" style="gap: 4px;">
                        <a href="{{ route('product-categories.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="fas fa-save mr-1"></i> Update Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

