@extends('layouts.main')

@section('title', 'Edit Blok')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('blocks.index') }}">Blok</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2 col-12">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Blok</h3>
                </div>

                <form action="{{ route('blocks.update', $block) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Nama Blok <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $block->name) }}" placeholder="Contoh: Blok Alpha 01" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="division">Afdeling / Divisi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                </div>
                                <input type="text" name="division" id="division"
                                    class="form-control @error('division') is-invalid @enderror"
                                    value="{{ old('division', $block->division) }}" placeholder="Contoh: Afdeling 1 / Divisi Utara" required>
                                @error('division')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="area_ha">Luas Area (Hektar / Ha) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0.01" name="area_ha" id="area_ha"
                                    class="form-control @error('area_ha') is-invalid @enderror"
                                    value="{{ old('area_ha', $block->area_ha) }}" placeholder="Contoh: 25.50" required>
                                <div class="input-group-append">
                                    <span class="input-group-text font-weight-bold">Ha</span>
                                </div>
                                @error('area_ha')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="crop_type">Jenis Tanaman <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-seedling"></i></span>
                                </div>
                                <input type="text" name="crop_type" id="crop_type"
                                    class="form-control @error('crop_type') is-invalid @enderror"
                                    value="{{ old('crop_type', $block->crop_type) }}" placeholder="Contoh: Kelapa Sawit, Padi, Karet" required>
                                @error('crop_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-end" style="gap: 4px;">
                        <a href="{{ route('blocks.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="fas fa-save mr-1"></i> Update Blok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
