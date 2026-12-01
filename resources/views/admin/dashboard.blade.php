@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="bi bi-people fs-4 text-primary"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Peserta</div>
                        <div class="fs-4 fw-bold">{{ $totalPeserta }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-info bg-opacity-10 p-3">
                        <i class="bi bi-calendar3 fs-4 text-info"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Jadwal</div>
                        <div class="fs-4 fw-bold">{{ $totalJadwal }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="bi bi-check-circle fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Jadwal Selesai</div>
                        <div class="fs-4 fw-bold">{{ $jadwalSelesai }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                        <i class="bi bi-clock fs-4 text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Jadwal Belum</div>
                        <div class="fs-4 fw-bold">{{ $jadwalBelum }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-semibold">Jadwal Terbaru</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Organisasi</th>
                            <th>Tanggal</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalTerbaru as $jadwal)
                            <tr>
                                <td>
                                    {{ $jadwal->nama_organisasi }}
                                    <span class="text-muted small">(MPH ke-{{ $jadwal->mph_ke }})</span>
                                </td>
                                <td>{{ $jadwal->tanggal->format('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $jadwal->mode === 'Online' ? 'bg-info' : 'bg-secondary' }}">
                                        {{ $jadwal->mode }}
                                    </span>
                                </td>
                                <td>
                                    <span
                                        class="badge {{ $jadwal->status === 'Selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $jadwal->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.presensi.index', $jadwal->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Lihat Presensi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada jadwal musyawarah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
