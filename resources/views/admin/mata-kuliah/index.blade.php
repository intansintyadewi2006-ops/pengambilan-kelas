@extends('layouts.app')

@section('title', 'Kelola Mata Kuliah | SIMAK-NG UNUD')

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
</style>
@endpush

@section('content')
<div class="container">
    {{-- Header Halaman --}}
    <div class="admin-hero p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-semibold mb-2">
                    <i class="bi bi-book-half me-1"></i> Data Master Akademik
                </span>
                <h2 class="fw-bold mb-1">Kelola Mata Kuliah</h2>
                <p class="text-white-50 mb-0">
                    Tambah, perbarui, atau hapus daftar mata kuliah beserta bobot SKS dan semester penawaran.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('admin.mata-kuliah.create') }}" class="btn btn-warning fw-semibold rounded-3 px-4 py-2 shadow-sm">
                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Mata Kuliah
                </a>
            </div>
        </div>
    </div>

    {{-- Tabel Data Mata Kuliah --}}
    <div class="card card-modern overflow-hidden">
        <div class="card-header bg-white border-bottom px-4 py-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchMk" class="form-control bg-light border-start-0" placeholder="Cari kode atau nama mata kuliah...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="filterSemester" class="form-select bg-light">
                        <option value="">Semua Semester</option>
                        @for($s = 1; $s <= 8; $s++)
                            <option value="{{ $s }}">Semester {{ $s }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="badge bg-dark-subtle text-dark rounded-pill px-3 py-2 fw-semibold">
                        Total: {{ $mataKuliah->count() }} Mata Kuliah
                    </span>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-modern mb-0" id="tableMk">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">#</th>
                        <th style="width: 140px;">Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th class="text-center" style="width: 110px;">SKS</th>
                        <th class="text-center" style="width: 140px;">Semester</th>
                        <th class="text-end" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mataKuliah as $index => $mk)
                        <tr class="mk-row"
                            data-search="{{ strtolower($mk->kode . ' ' . $mk->nama) }}"
                            data-semester="{{ $mk->semester }}">
                            <td class="text-center fw-semibold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <span class="badge bg-dark text-white rounded-2 px-2 py-1 fw-semibold">
                                    {{ $mk->kode }}
                                </span>
                            </td>
                            <td class="fw-bold text-dark">{{ $mk->nama }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">
                                    {{ $mk->sks }} SKS
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3 py-1">
                                    Semester {{ $mk->semester }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.mata-kuliah.edit', $mk->id) }}" class="btn btn-outline-primary btn-sm rounded-3 px-2.5" title="Edit Mata Kuliah">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm rounded-3 px-2.5"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalHapusMk"
                                            data-action="{{ route('admin.mata-kuliah.destroy', $mk->id) }}"
                                            data-nama="{{ $mk->kode }} - {{ $mk->nama }}"
                                            title="Hapus Mata Kuliah">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-book fs-1 d-block mb-2"></i>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Data Mata Kuliah</h6>
                                <p class="small mb-3">Tambahkan mata kuliah pertama untuk mulai membuka kelas perkuliahan.</p>
                                <a href="{{ route('admin.mata-kuliah.create') }}" class="btn btn-simak px-4">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Mata Kuliah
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
<div class="modal fade" id="modalHapusMk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Hapus Mata Kuliah
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted mb-2">Anda yakin ingin menghapus data mata kuliah berikut?</p>
                <div class="p-3 rounded-3 bg-light border fw-bold text-dark" id="hapusMkNama">-</div>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-info-circle me-1"></i>Mata kuliah yang sudah memiliki kelas aktif tidak dapat dihapus.
                </small>
            </div>
            <div class="modal-footer border-0 bg-light px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <form id="formHapusMk" method="POST" action="" class="m-0">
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
    const modalHapus = document.getElementById('modalHapusMk');
    if (modalHapus) {
        modalHapus.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('formHapusMk').action = btn.getAttribute('data-action');
            document.getElementById('hapusMkNama').textContent = btn.getAttribute('data-nama');
        });
    }

    // Pencarian & Filter Semester
    const searchMk = document.getElementById('searchMk');
    const filterSemester = document.getElementById('filterSemester');
    const rows = document.querySelectorAll('.mk-row');

    function filterTable() {
        const q = (searchMk.value || '').toLowerCase().trim();
        const sem = filterSemester.value;

        rows.forEach(row => {
            const matchSearch = !q || row.dataset.search.includes(q);
            const matchSem = !sem || row.dataset.semester === sem;
            row.classList.toggle('d-none', !(matchSearch && matchSem));
        });
    }

    searchMk?.addEventListener('input', filterTable);
    filterSemester?.addEventListener('change', filterTable);
</script>
@endpush