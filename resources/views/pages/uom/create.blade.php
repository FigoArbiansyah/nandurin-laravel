@extends('layouts.main')

@section('title', 'Tambah Satuan (UOM)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('units-of-measure.index') }}">Satuan</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2 col-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Satuan</h3>
                </div>

                <form action="{{ route('units-of-measure.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="code">Kode Satuan <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="code"
                                class="form-control text-uppercase @error('code') is-invalid @enderror"
                                value="{{ old('code') }}" placeholder="Contoh: KG, LTR, SAK, PCS" maxlength="20" required>
                            <small class="form-text text-muted">Akan otomatis disimpan dalam huruf kapital (uppercase).</small>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="name">Nama Satuan <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="Contoh: Kilogram, Liter, Sak / Karung" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-end" style="gap: 4px;">
                        <a href="{{ route('units-of-measure.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

