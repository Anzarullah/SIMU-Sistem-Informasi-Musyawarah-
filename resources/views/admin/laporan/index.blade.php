@extends('layouts.app')

@section('title', 'Laporan Kehadiran')
@section('page-title', 'Laporan Kehadiran')

@section('content')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-semibold">Filter Laporan</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Periode</label>
                    <select name="periode" class="form-select" id="periodeSelect">
                        <option value="">-- Semua Periode --</option>
                        <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                        <option value="tahunan" {{ $periode === 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                    </select>
                </div>
                <div class="col-md-3" id="bulanField" style="{{ $periode === 'bulanan' ? '' : 'display:none;' }}">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="">-- Pilih Bulan --</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" {{ (int) $bulan === $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3" id="tahunField"
                    style="{{ in_array($periode, ['bulanan', 'tahunan']) ? '' : 'display:none;' }}">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun" class="form-control" value="{{ $tahun }}" min="2000"
                        max="2099" placeholder="Contoh: 2025">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold">
                Laporan Kehadiran
                @if ($periode === 'bulanan' && $bulan && $tahun)
                    — {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
                @elseif($periode === 'tahunan' && $tahun)
                    — Tahun {{ $tahun }}
                @else
                    — Semua Periode
                @endif
            </h6>
            <span class="badge bg-secondary">{{ $jadwal->count() }} jadwal</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Agenda</th>
                            <th>Tanggal</th>
                            <th>Waktu Selesai</th>
                            <th>Jumlah Hadir</th>
                            <th>Jumlah Tidak Hadir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwal as $index => $j)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    {{ $j->nama_organisasi }}
                                    <span class="text-muted small">(MPH ke-{{ $j->mph_ke }})</span>
                                </td>
                                <td>{{ $j->tanggal->format('d M Y') }}</td>
                                <td>
                                    @if ($j->selesai_at)
                                        {{ $j->selesai_at->format('d M Y, H:i') }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-success">{{ $j->jumlah_hadir }}</span></td>
                                <td><span class="badge bg-danger">{{ $j->jumlah_tidak }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada data laporan untuk periode yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const periodeSelect = document.getElementById('periodeSelect');
        const bulanField = document.getElementById('bulanField');
        const tahunField = document.getElementById('tahunField');

        periodeSelect.addEventListener('change', function() {
            const val = this.value;
            bulanField.style.display = val === 'bulanan' ? '' : 'none';
            tahunField.style.display = (val === 'bulanan' || val === 'tahunan') ? '' : 'none';
        });
    </script>
@endpush
