<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Presensi - {{ $jadwal->nama_organisasi }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .form-card {
            width: 100%;
            max-width: 520px;
        }
    </style>
</head>

<body>
    <div class="form-card">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white text-center py-3">
                <h5 class="mb-1">Form Presensi Musyawarah</h5>
                <p class="mb-0 small opacity-75">{{ $jadwal->nama_organisasi }} — MPH ke-{{ $jadwal->mph_ke }}</p>
            </div>
            <div class="card-body p-4">
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="row g-2">
                        <div class="col-5 text-muted small">Tanggal</div>
                        <div class="col-7 small">: {{ $jadwal->tanggal->format('d M Y') }}</div>
                        <div class="col-5 text-muted small">Hari</div>
                        <div class="col-7 small">: {{ $jadwal->hari }}</div>
                        <div class="col-5 text-muted small">Mode</div>
                        <div class="col-7 small">: {{ $jadwal->mode }}</div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('presensi.store', $jadwal->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}" placeholder="Masukkan nama Anda" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">SKUO / Cabang <span class="text-danger">*</span></label>
                        <input type="text" name="skuo_cabang"
                            class="form-control @error('skuo_cabang') is-invalid @enderror"
                            value="{{ old('skuo_cabang') }}" placeholder="Masukkan SKUO atau Cabang" required>
                        @error('skuo_cabang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status Kehadiran <span
                                class="text-danger">*</span></label>
                        <div class="d-flex gap-3 flex-wrap">
                            @foreach (['Hadir', 'Tidak Hadir', 'Izin'] as $status)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_kehadiran"
                                        id="status_{{ $loop->index }}" value="{{ $status }}"
                                        {{ old('status_kehadiran') === $status ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="status_{{ $loop->index }}">
                                        {{ $status }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('status_kehadiran')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Kirim Presensi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
