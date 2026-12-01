@extends('layouts.app')

@section('title', 'Kelola Mahasiswa | SIMAK-NG UNUD')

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

    .avatar-mhs {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #dcfce7;
        color: #15803d;
        font-weight: 700;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
@php
    $daftarAngkatan = $mahasiswa->pluck('angkatan')->filter()->unique()->sortDesc()->values();
@endphp

<div class="container">
    {{-- Header Halaman --}}
    <div class="admin-hero p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-semibold mb-2">
                    <i class="bi bi-people-fill me-1"></i> Data Master Akademik
                </span>
                <h2 class="fw-bold mb-1">Kelola Data Mahasiswa</h2>
                <p class="text-white-50 mb-0">
                    Kelola profil mahasiswa sekaligus akun login SIMAK-NG untuk akses pengambilan kelas (KRS).
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-warning fw-semibold rounded-3 px-4 py-2 shadow-sm">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Mahasiswa
                </a>
            </div>
        </div>
    </div>

    {{-- Tabel Data Mahasiswa --}}
    <div class="card card-modern overflow-hidden">
        <div class="card-header bg-white border-bottom px-4 py-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchMhs" class="form-control bg-light border-start-0" placeholder="Cari NIM, nama, email, atau prodi...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="filterAngkatan" class="form-select bg-light">
                        <option value="">Semua Angkatan</option>
                        @foreach($daftarAngkatan as $thn)
                            <option value="{{ $thn }}">Angkatan {{ $thn }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="badge bg-dark-subtle text-dark rounded-pill px-3 py-2 fw-semibold">
                        Total: {{ $mahasiswa->count() }} Mahasiswa
                    </span>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-modern mb-0">
                <thead>
                    <tr>
                        <th style="width: 55px;" class="text-center">#</th>
                        <th style="width: 165px;">NIM</th>
                        <th>Nama &amp; Akun Email</th>
                        <th>Program Studi</th>
                        <th class="text-center" style="width: 120px;">Angkatan</th>
                        <th class="text-end" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswa as $index => $mhs)
                        @php
                            $emailMhs = $mhs->user->email ?? '-';
                        @endphp
                        <tr class="mhs-row"
                            data-search="{{ strtolower($mhs->nim . ' ' . $mhs->nama . ' ' . $emailMhs . ' ' . $mhs->prodi) }}"
                            data-angkatan="{{ $mhs->angkatan }}">
                            <td class="text-center fw-semibold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <span class="badge bg-dark text-white rounded-2 px-2.5 py-1.5 fw-semibold">
                                    {{ $mhs->nim }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-mhs">
                                        <i class="bi bi-mortarboard-fill"></i>
                                    </span>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $mhs->nama }}</div>
                                        <small class="text-muted">
                                            <i class="bi bi-envelope me-1"></i>{{ $emailMhs }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-medium text-dark">{{ $mhs->prodi }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">
                                    {{ $mhs->angkatan }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.mahasiswa.edit', $mhs->id) }}" class="btn btn-outline-primary btn-sm rounded-3 px-2.5" title="Edit Mahasiswa">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm rounded-3 px-2.5"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalHapusMhs"
                                            data-action="{{ route('admin.mahasiswa.destroy', $mhs->id) }}"
                                            data-nama="{{ $mhs->nama }} ({{ $mhs->nim }})"
                                            title="Hapus Mahasiswa">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2"></i>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Data Mahasiswa</h6>
                                <p class="small mb-3">Tambahkan data mahasiswa beserta akun login untuk mulai mengambil kelas.</p>
                                <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-simak px-4">
                                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Mahasiswa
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
<div class="modal fade" id="modalHapusMhs" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Hapus Data Mahasiswa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted mb-2">Anda yakin ingin menghapus data mahasiswa berikut?</p>
                <div class="p-3 rounded-3 bg-light border fw-bold text-dark" id="hapusMhsNama">-</div>
                <small class="text-danger d-block mt-2">
                    <i class="bi bi-exclamation-circle me-1"></i>Akun login dan riwayat KRS mahasiswa ini akan ikut terhapus secara permanen.
                </small>
            </div>
            <div class="modal-footer border-0 bg-light px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <form id="formHapusMhs" method="POST" action="" class="m-0">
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
    const modalHapusMhs = document.getElementById('modalHapusMhs');
    if (modalHapusMhs) {
        modalHapusMhs.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('formHapusMhs').action = btn.getAttribute('data-action');
            document.getElementById('hapusMhsNama').textContent = btn.getAttribute('data-nama');
        });
    }

    // Pencarian & Filter Angkatan
    const searchMhs = document.getElementById('searchMhs');
    const filterAngkatan = document.getElementById('filterAngkatan');
    const mhsRows = document.querySelectorAll('.mhs-row');

    function filterMhsTable() {
        const q = (searchMhs.value || '').toLowerCase().trim();
        const thn = filterAngkatan.value;

        mhsRows.forEach(row => {
            const matchSearch = !q || row.dataset.search.includes(q);
            const matchAngkatan = !thn || row.dataset.angkatan === thn;
            row.classList.toggle('d-none', !(matchSearch && matchAngkatan));
        });
    }

    searchMhs?.addEventListener('input', filterMhsTable);
    filterAngkatan?.addEventListener('change', filterMhsTable);
</script>
@endpush