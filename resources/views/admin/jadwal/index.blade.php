@extends('layouts.app')

@section('title', 'Daftar Jadwal')
@section('page-title', 'Daftar Jadwal')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-semibold">Daftar Jadwal Musyawarah</h5>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Organisasi</th>
                            <th>MPH Ke</th>
                            <th>Mode</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwal as $index => $j)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $j->nama_organisasi }}</td>
                                <td>{{ $j->mph_ke }}</td>
                                <td>
                                    <span class="badge {{ $j->mode === 'Online' ? 'bg-info' : 'bg-secondary' }}">
                                        {{ $j->mode }}
                                    </span>
                                </td>
                                <td>{{ $j->tanggal->format('d M Y') }}</td>
                                <td>{{ $j->hari }}</td>
                                <td>
                                    <span
                                        class="badge {{ $j->status === 'Selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $j->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <a href="{{ route('admin.presensi.index', $j->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="Lihat Presensi">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.jadwal.edit', $j->id) }}"
                                            class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if ($j->status === 'Belum')
                                            <form method="POST" action="{{ route('admin.jadwal.updateStatus', $j->id) }}"
                                                class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-success"
                                                    title="Tandai Selesai"
                                                    onclick="return confirm('Tandai jadwal ini sebagai Selesai?')">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" data-id="{{ $j->id }}"
                                            data-nama="{{ $j->nama_organisasi }}" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada jadwal musyawarah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus jadwal <strong id="deleteNama"></strong>?
                    Seluruh data presensi terkait juga akan ikut terhapus.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');
            document.getElementById('deleteNama').textContent = nama;
            document.getElementById('deleteForm').action = '/admin/jadwal/' + id;
        });
    </script>
@endpush
