@extends('layouts.app')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal')

@section('content')
    <div class="card border-0 shadow-sm" style="max-width: 700px;">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-semibold">Form Edit Jadwal Musyawarah</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.jadwal.update', $jadwal->id) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Nama Organisasi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_organisasi"
                            class="form-control @error('nama_organisasi') is-invalid @enderror"
                            value="{{ old('nama_organisasi', $jadwal->nama_organisasi) }}" maxlength="255" required>
                        @error('nama_organisasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">MPH Ke <span class="text-danger">*</span></label>
                        <input type="number" name="mph_ke" class="form-control @error('mph_ke') is-invalid @enderror"
                            value="{{ old('mph_ke', $jadwal->mph_ke) }}" min="1" required>
                        @error('mph_ke')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mode <span class="text-danger">*</span></label>
                        <select name="mode" class="form-select @error('mode') is-invalid @enderror" required>
                            <option value="Online" {{ old('mode', $jadwal->mode) === 'Online' ? 'selected' : '' }}>Online
                            </option>
                            <option value="Offline" {{ old('mode', $jadwal->mode) === 'Offline' ? 'selected' : '' }}>Offline
                            </option>
                        </select>
                        @error('mode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal', $jadwal->tanggal->format('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Hari <span class="text-danger">*</span></label>
                        <select name="hari" class="form-select @error('hari') is-invalid @enderror" required>
                            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                <option value="{{ $hari }}"
                                    {{ old('hari', $jadwal->hari) === $hari ? 'selected' : '' }}>{{ $hari }}
                                </option>
                            @endforeach
                        </select>
                        @error('hari')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Belum" {{ old('status', $jadwal->status) === 'Belum' ? 'selected' : '' }}>Belum
                            </option>
                            <option value="Selesai" {{ old('status', $jadwal->status) === 'Selesai' ? 'selected' : '' }}>
                                Selesai</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
