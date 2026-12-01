@extends('layouts.app')

@section('title', 'Daftar Peserta')
@section('page-title', 'Daftar Peserta')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-semibold">Daftar Peserta</h5>
        <a href="{{ route('admin.peserta.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Peserta
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>SKUO</th>
                            <th>Amanah</th>
                            <th>Urutan</th>
                            <th>Nama</th>
                            <th>Nama Lengkap</th>
                            <th>Keaktifan</th>
                            <th>No HP</th>
                            <th>Domisili</th>
                            <th>Marhalah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peserta as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="badge bg-secondary">{{ $p->skuo }}</span></td>
                                <td>{{ $p->amanah }}</td>
                                <td>{{ $p->urutan }}</td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->nama_lengkap }}</td>
                                <td>{{ $p->keaktifan_pengurus }}</td>
                                <td>{{ $p->no_hp ?? '-' }}</td>
                                <td>{{ $p->domisili ?? '-' }}</td>
                                <td>{{ $p->marhalah }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.peserta.edit', $p->id) }}"
                                            class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" data-id="{{ $p->id }}"
                                            data-nama="{{ $p->nama }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    Belum ada data peserta.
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
                    Apakah Anda yakin ingin menghapus peserta <strong id="deleteNama"></strong>?
                    Data presensi terkait juga akan ikut terhapus.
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
            document.getElementById('deleteForm').action = '/admin/peserta/' + id;
        });
    </script>
@endpush
