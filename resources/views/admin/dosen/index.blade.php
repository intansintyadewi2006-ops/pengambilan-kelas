@extends('layouts.app')

@section('title', 'Kelola Dosen | SIMAK-NG UNUD')

@push('styles')
<style>
    .admin-hero {
        background: linear-gradient(135deg, #0b1120 0%, #1e293b 55%, #991b1b 100%);
        border-radius: 20px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .admin-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(245, 158, 11, 0.14);
        top: -80px;
        right: -40px;
        pointer-events: none;
    }

    .avatar-dosen {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #e0f2fe;
        color: #0369a1;
        font-weight: 700;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<div class="container">
    {{-- Header Halaman --}}
    <div class="admin-hero p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-semibold mb-2">
                    <i class="bi bi-person-badge-fill me-1"></i> Data Master Akademik
                </span>
                <h2 class="fw-bold mb-1">Kelola Data Dosen</h2>
                <p class="text-white-50 mb-0">
                    Tambah, ubah, atau hapus data dosen pengampu mata kuliah yang terdaftar pada sistem SIMAK-NG.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('admin.dosen.create') }}" class="btn btn-warning fw-semibold rounded-3 px-4 py-2 shadow-sm">
                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Dosen
                </a>
            </div>
        </div>
    </div>

    {{-- Tabel Data Dosen --}}
    <div class="card card-modern overflow-hidden">
        <div class="card-header bg-white border-bottom px-4 py-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchDosen" class="form-control bg-light border-start-0" placeholder="Cari NIDN atau nama dosen...">
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="badge bg-dark-subtle text-dark rounded-pill px-3 py-2 fw-semibold">
                        Total: {{ $dosen->count() }} Dosen
                    </span>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-modern mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">#</th>
                        <th style="width: 200px;">NIDN</th>
                        <th>Nama Dosen</th>
                        <th class="text-end" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dosen as $index => $item)
                        <tr class="dosen-row" data-search="{{ strtolower($item->nidn . ' ' . $item->nama) }}">
                            <td class="text-center fw-semibold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <span class="badge bg-dark text-white rounded-2 px-2.5 py-1.5 fw-semibold">
                                    <i class="bi bi-upc-scan me-1 text-warning"></i>{{ $item->nidn }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-dosen">
                                        <i class="bi bi-person-fill"></i>
                                    </span>
                                    <span class="fw-bold text-dark">{{ $item->nama }}</span>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.dosen.edit', $item->id) }}" class="btn btn-outline-primary btn-sm rounded-3 px-2.5" title="Edit Dosen">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm rounded-3 px-2.5"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalHapusDosen"
                                            data-action="{{ route('admin.dosen.destroy', $item->id) }}"
                                            data-nama="{{ $item->nama }} (NIDN: {{ $item->nidn }})"
                                            title="Hapus Dosen">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-person-badge fs-1 d-block mb-2"></i>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Data Dosen</h6>
                                <p class="small mb-3">Tambahkan data dosen terlebih dahulu untuk ditugaskan ke kelas perkuliahan.</p>
                                <a href="{{ route('admin.dosen.create') }}" class="btn btn-simak px-4">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Dosen
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal fade" id="modalHapusDosen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Hapus Data Dosen
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted mb-2">Anda yakin ingin menghapus data dosen berikut?</p>
                <div class="p-3 rounded-3 bg-light border fw-bold text-dark" id="hapusDosenNama">-</div>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-info-circle me-1"></i>Dosen yang masih mengampu kelas aktif tidak dapat dihapus.
                </small>
            </div>
            <div class="modal-footer border-0 bg-light px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <form id="formHapusDosen" method="POST" action="" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-3 px-4 fw-semibold">
                        <i class="bi bi-trash3 me-1"></i> Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Modal Hapus
    const modalHapusDosen = document.getElementById('modalHapusDosen');
    if (modalHapusDosen) {
        modalHapusDosen.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('formHapusDosen').action = btn.getAttribute('data-action');
            document.getElementById('hapusDosenNama').textContent = btn.getAttribute('data-nama');
        });
    }

    // Pencarian Instan
    const searchDosen = document.getElementById('searchDosen');
    const dosenRows = document.querySelectorAll('.dosen-row');

    searchDosen?.addEventListener('input', function () {
        const q = (this.value || '').toLowerCase().trim();
        dosenRows.forEach(row => {
            row.classList.toggle('d-none', q && !row.dataset.search.includes(q));
        });
    });
</script>
@endpush