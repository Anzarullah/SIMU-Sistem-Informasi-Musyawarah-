@extends('layouts.app')

@section('title', 'Data Presensi - ' . $jadwal->nama_organisasi)
@section('page-title', 'Data Presensi')

@section('content')
    {{-- Header Info Jadwal --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-1">{{ $jadwal->nama_organisasi }}</h5>
                    <p class="text-muted mb-0">
                        MPH ke-{{ $jadwal->mph_ke }} &bull;
                        {{ $jadwal->tanggal->format('d M Y') }} ({{ $jadwal->hari }}) &bull;
                        <span
                            class="badge {{ $jadwal->mode === 'Online' ? 'bg-info' : 'bg-secondary' }}">{{ $jadwal->mode }}</span>
                        <span
                            class="badge {{ $jadwal->status === 'Selesai' ? 'bg-success' : 'bg-warning text-dark' }} ms-1">{{ $jadwal->status }}</span>
                    </p>
                </div>
                <div>
                    <label class="form-label text-muted small mb-1">Tautan Presensi Publik:</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" id="tautanPresensi" value="{{ $jadwal->tautan_presensi }}"
                            readonly>
                        <button class="btn btn-outline-secondary" type="button" onclick="copyTautan()">
                            <i class="bi bi-clipboard"></i> Salin
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-3">
                    <div class="fs-3 fw-bold text-primary">{{ $totalPeserta }}</div>
                    <div class="text-muted small">Total Peserta</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-3">
                    <div class="fs-3 fw-bold text-success">{{ $jumlahHadir }}</div>
                    <div class="text-muted small">Hadir</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-3">
                    <div class="fs-3 fw-bold text-danger">{{ $jumlahTidak }}</div>
                    <div class="text-muted small">Tidak Hadir</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-3">
                    <div class="fs-3 fw-bold text-warning">{{ $jumlahIzin }}</div>
                    <div class="text-muted small">Izin</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Persentase Kehadiran --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold">Persentase Kehadiran</span>
                        <span class="fs-5 fw-bold text-primary">{{ $persentase }}%</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $persentase }}%"
                            aria-valuenow="{{ $persentase }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                    <div class="text-muted small mt-1">
                        {{ $jumlahHadir }} dari {{ $totalPeserta }} peserta terdaftar
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Presensi --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold">Daftar Presensi</h6>
            <span class="badge bg-secondary">{{ $presensi->count() }} entri</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Cabang / SKUO</th>
                            <th>Status Kehadiran</th>
                            <th>Waktu Pengisian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($presensi as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->skuo_cabang }}</td>
                                <td>
                                    @if ($p->status_kehadiran === 'Hadir')
                                        <span class="badge bg-success">Hadir</span>
                                    @elseif($p->status_kehadiran === 'Tidak Hadir')
                                        <span class="badge bg-danger">Tidak Hadir</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Izin</span>
                                    @endif
                                </td>
                                <td>{{ $p->waktu_pengisian->format('d M Y, H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data presensi untuk jadwal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali ke Jadwal
        </a>
    </div>
@endsection

@push('scripts')
    <script>
        function copyTautan() {
            const input = document.getElementById('tautanPresensi');
            input.select();
            input.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(input.value).then(function() {
                alert('Tautan berhasil disalin!');
            }).catch(function() {
                document.execCommand('copy');
                alert('Tautan berhasil disalin!');
            });
        }
    </script>
@endpush
