@extends('layouts.app')

@section('title', 'Kelola Kelas & Kuota | SIMAK-NG UNUD')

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
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: rgba(245, 158, 11, 0.14);
        top: -90px;
        right: -50px;
        pointer-events: none;
    }

    .quota-progress {
        height: 10px;
        border-radius: 99px;
        background-color: #e2e8f0;
        overflow: hidden;
    }

    .summary-chip {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 14px;
        padding: 0.65rem 1rem;
        backdrop-filter: blur(6px);
    }
</style>
@endpush

@section('content')
@php
    $totalKelas = $kelas->count();
    $kelasPenuh = $kelas->filter(fn ($k) => ($k->kuota ?? 0) > 0 && ($k->terisi ?? 0) >= $k->kuota)->count();
    $kelasTersedia = $totalKelas - $kelasPenuh;
    $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
@endphp

<div class="container">
    {{-- Header Halaman --}}
    <div class="admin-hero p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-semibold mb-2">
                    <i class="bi bi-journal-bookmark-fill me-1"></i> Manajemen Kelas &amp; Kapasitas
                </span>
                <h2 class="fw-bold mb-1">Kelola Kelas &amp; Kuota</h2>
                <p class="text-white-50 mb-0">
                    Atur jadwal perkuliahan, dosen pengampu, ruang kelas, serta pantau keterisian kuota secara real-time.
                </p>
            </div>
            <div class="col-lg-5">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end align-items-center">
                    <div class="summary-chip text-center">
                        <div class="small text-white-50">Tersedia</div>
                        <div class="fs-5 fw-bold text-success-emphasis" style="color: #86efac !important;">{{ $kelasTersedia }}</div>
                    </div>
                    <div class="summary-chip text-center">
                        <div class="small text-white-50">Penuh</div>
                        <div class="fs-5 fw-bold" style="color: #fca5a5;">{{ $kelasPenuh }}</div>
                    </div>
                    <a href="{{ route('admin.kelas.create') }}" class="btn btn-warning fw-semibold rounded-3 px-4 py-2 shadow-sm ms-lg-1">
                        <i class="bi bi-plus-circle-fill me-1"></i> Tambah Kelas
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Data Kelas --}}
    <div class="card card-modern overflow-hidden">
        <div class="card-header bg-white border-bottom px-4 py-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchKelas" class="form-control bg-light border-start-0" placeholder="Cari mata kuliah, kode kelas, dosen, ruang...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="filterHari" class="form-select bg-light">
                        <option value="">Semua Hari</option>
                        @foreach($daftarHari as $hari)
                            <option value="{{ strtolower($hari) }}">{{ $hari }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select id="filterStatus" class="form-select bg-light">
                        <option value="">Semua Kuota</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="hampir">Hampir Penuh</option>
                        <option value="penuh">Penuh</option>
                    </select>
                </div>
                <div class="col-md-2 text-md-end">
                    <button type="button" id="resetFilterKelas" class="btn btn-outline-secondary w-100 rounded-3">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-modern mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;" class="text-center">#</th>
                        <th>Mata Kuliah &amp; Kelas</th>
                        <th>Dosen Pengampu</th>
                        <th>Jadwal &amp; Ruang</th>
                        <th style="min-width: 215px;">Progress Kuota</th>
                        <th class="text-center">Status</th>
                        <th class="text-end" style="width: 155px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelas as $index => $item)
                        @php
                            $terisi = (int) ($item->terisi ?? 0);
                            $kuota = (int) ($item->kuota ?? 0);
                            $persen = $kuota > 0 ? min(100, round(($terisi / $kuota) * 100)) : 0;
                            $isPenuh = $kuota > 0 && $terisi >= $kuota;

                            if ($isPenuh) {
                                $barClass = 'bg-danger';
                                $badgeClass = 'bg-danger text-white';
                                $statusText = 'PENUH';
                                $statusKey = 'penuh';
                                $statusIcon = 'bi-lock-fill';
                            } elseif ($persen >= 70) {
                                $barClass = 'bg-warning';
                                $badgeClass = 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
                                $statusText = 'Hampir Penuh';
                                $statusKey = 'hampir';
                                $statusIcon = 'bi-exclamation-circle-fill';
                            } else {
                                $barClass = 'bg-success';
                                $badgeClass = 'bg-success-subtle text-success border border-success-subtle';
                                $statusText = 'Tersedia';
                                $statusKey = 'tersedia';
                                $statusIcon = 'bi-check-circle-fill';
                            }

                            $namaMk = $item->mataKuliah->nama ?? '-';
                            $kodeMk = $item->mataKuliah->kode ?? '';
                            $sks = $item->mataKuliah->sks ?? '-';
                            $namaDosen = $item->dosen->nama ?? '-';
                            $jamMulai = $item->jam_mulai ? substr($item->jam_mulai, 0, 5) : '-';
                            $jamSelesai = $item->jam_selesai ? substr($item->jam_selesai, 0, 5) : '-';
                            $searchStr = strtolower("$namaMk $kodeMk {$item->kode_kelas} $namaDosen {$item->hari} {$item->ruang}");
                        @endphp
                        <tr class="kelas-row"
                            data-search="{{ $searchStr }}"
                            data-hari="{{ strtolower($item->hari ?? '') }}"
                            data-status="{{ $statusKey }}">
                            <td class="text-center fw-semibold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ $namaMk }}
                                    <span class="badge bg-dark text-white ms-1">{{ $item->kode_kelas }}</span>
                                </div>
                                <small class="text-muted">{{ $kodeMk }} &bull; {{ $sks }} SKS</small>
                            </td>
                            <td class="fw-medium text-dark">{{ $namaDosen }}</td>
                            <td>
                                <div class="small fw-semibold text-dark">
                                    <i class="bi bi-calendar-event text-danger me-1"></i>{{ $item->hari }}, {{ $jamMulai }} - {{ $jamSelesai }}
                                </div>
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $item->ruang }}
                                </small>
                            </td>
                            <td>
                                <div class="d-flex justify-content-between small fw-semibold mb-1">
                                    <span>{{ $terisi }} / {{ $kuota }} Kursi</span>
                                    <span class="{{ $isPenuh ? 'text-danger fw-bold' : 'text-muted' }}">{{ $persen }}%</span>
                                </div>
                                <div class="progress quota-progress">
                                    <div class="progress-bar {{ $barClass }}"
                                        role="progressbar"
                                        @style(["width: {$persen}%"])
                                        aria-valuenow="{{ $persen }}"
                                        aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2 fw-semibold">
                                    <i class="bi {{ $statusIcon }} me-1"></i>{{ $statusText }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.kelas.edit', $item->id) }}" class="btn btn-outline-primary btn-sm rounded-3 px-2.5" title="Edit Kelas">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm rounded-3 px-2.5"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalHapusKelas"
                                            data-action="{{ route('admin.kelas.destroy', $item->id) }}"
                                            data-nama="{{ $namaMk }} - Kelas {{ $item->kode_kelas }} ({{ $item->hari }}, {{ $jamMulai }}-{{ $jamSelesai }})"
                                            title="Hapus Kelas">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-bookmark fs-1 d-block mb-2"></i>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Kelas Dibuka</h6>
                                <p class="small mb-3">Buat kelas baru dengan kuota tertentu agar mahasiswa dapat mulai mengisi KRS.</p>
                                <a href="{{ route('admin.kelas.create') }}" class="btn btn-simak px-4">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Kelas
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Kelas --}}
<div class="modal fade" id="modalHapusKelas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Hapus Data Kelas
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted mb-2">Anda yakin ingin menghapus kelas berikut?</p>
                <div class="p-3 rounded-3 bg-light border fw-bold text-dark" id="hapusKelasNama">-</div>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-info-circle me-1"></i>Kelas yang masih memiliki peserta aktif atau riwayat KRS tidak dapat dihapus.
                </small>
            </div>
            <div class="modal-footer border-0 bg-light px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <form id="formHapusKelas" method="POST" action="" class="m-0">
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
    const modalHapusKelas = document.getElementById('modalHapusKelas');
    if (modalHapusKelas) {
        modalHapusKelas.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('formHapusKelas').action = btn.getAttribute('data-action');
            document.getElementById('hapusKelasNama').textContent = btn.getAttribute('data-nama');
        });
    }

    // Pencarian & Filter
    const searchKelas = document.getElementById('searchKelas');
    const filterHari = document.getElementById('filterHari');
    const filterStatus = document.getElementById('filterStatus');
    const resetBtn = document.getElementById('resetFilterKelas');
    const kelasRows = document.querySelectorAll('.kelas-row');

    function applyKelasFilter() {
        const q = (searchKelas.value || '').toLowerCase().trim();
        const hari = filterHari.value;
        const status = filterStatus.value;

        kelasRows.forEach(row => {
            const matchSearch = !q || row.dataset.search.includes(q);
            const matchHari = !hari || row.dataset.hari === hari;
            const matchStatus = !status || row.dataset.status === status;
            row.classList.toggle('d-none', !(matchSearch && matchHari && matchStatus));
        });
    }

    searchKelas?.addEventListener('input', applyKelasFilter);
    filterHari?.addEventListener('change', applyKelasFilter);
    filterStatus?.addEventListener('change', applyKelasFilter);
    resetBtn?.addEventListener('click', () => {
        searchKelas.value = '';
        filterHari.value = '';
        filterStatus.value = '';
        applyKelasFilter();
    });
</script>
@endpush