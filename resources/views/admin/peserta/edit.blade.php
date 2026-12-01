@extends('layouts.app')

@section('title', 'Edit Peserta')
@section('page-title', 'Edit Peserta')

@section('content')
    <div class="card border-0 shadow-sm" style="max-width: 800px;">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-semibold">Form Edit Peserta</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.peserta.update', $peserta->id) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nomor Urut <span class="text-danger">*</span></label>
                        <input type="number" name="nomor_urut"
                            class="form-control @error('nomor_urut') is-invalid @enderror"
                            value="{{ old('nomor_urut', $peserta->nomor_urut) }}" min="1" required>
                        @error('nomor_urut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">SKUO <span class="text-danger">*</span></label>
                        <input type="text" name="skuo" class="form-control @error('skuo') is-invalid @enderror"
                            value="{{ old('skuo', $peserta->skuo) }}" maxlength="50" required>
                        @error('skuo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Amanah <span class="text-danger">*</span></label>
                        <input type="text" name="amanah" class="form-control @error('amanah') is-invalid @enderror"
                            value="{{ old('amanah', $peserta->amanah) }}" maxlength="255" required>
                        @error('amanah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Urutan <span class="text-danger">*</span></label>
                        <input type="number" name="urutan" class="form-control @error('urutan') is-invalid @enderror"
                            value="{{ old('urutan', $peserta->urutan) }}" min="1" required>
                        @error('urutan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama', $peserta->nama) }}" maxlength="255" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap"
                            class="form-control @error('nama_lengkap') is-invalid @enderror"
                            value="{{ old('nama_lengkap', $peserta->nama_lengkap) }}" maxlength="255" required>
                        @error('nama_lengkap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Keaktifan Pengurus <span class="text-danger">*</span></label>
                        <input type="text" name="keaktifan_pengurus"
                            class="form-control @error('keaktifan_pengurus') is-invalid @enderror"
                            value="{{ old('keaktifan_pengurus', $peserta->keaktifan_pengurus) }}" maxlength="100" required>
                        @error('keaktifan_pengurus')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Marhalah <span class="text-danger">*</span></label>
                        <input type="text" name="marhalah" class="form-control @error('marhalah') is-invalid @enderror"
                            value="{{ old('marhalah', $peserta->marhalah) }}" maxlength="100" required>
                        @error('marhalah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                            value="{{ old('no_hp', $peserta->no_hp) }}" maxlength="20">
                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Domisili</label>
                        <input type="text" name="domisili" class="form-control @error('domisili') is-invalid @enderror"
                            value="{{ old('domisili', $peserta->domisili) }}" maxlength="255">
                        @error('domisili')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('admin.peserta.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
