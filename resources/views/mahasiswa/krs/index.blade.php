@extends('layouts.app')

@section('title', 'Kelas Saya (KRS) | SIMAK-NG UNUD')

@push('styles')
<style>
    .krs-hero {
        background: linear-gradient(135deg, #0b1120 0%, #1e293b 55%, #991b1b 100%);
        border-radius: 20px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .krs-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(245, 158, 11, 0.14);
        bottom: -80px;
        right: -40px;
        pointer-events: none;
    }

    .summary-chip {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 14px;
        padding: 0.75rem 1.15rem;
        backdrop-filter: blur(6px);
    }
</style>
@endpush

@section('content')
@php
    $totalKelasAktif = $krsAktif->count();
    $totalSksAktif = $krsAktif->sum(fn ($item) => (int) ($item->kelas->mataKuliah->sks ?? 0));
@endphp

<div class="container">
    {{-- Header Kelas Saya --}}
    <div class="krs-hero p-4 p-lg-5 mb-4 shadow-sm">
        <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-semibold mb-2">
                    <i class="bi bi-check2-square me-1"></i> Kartu Rencana Studi Aktif
                </span>
                <h2 class="fw-bold mb-1">Kelas Saya</h2>
                <p class="text-white-50 mb-0">
                    Kelola seluruh kelas yang sedang Anda ambil. Pembatalan kelas akan langsung mengembalikan 1 kursi ke kuota kelas terkait.
                </p>
            </div>
            <div class="col-lg-5">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end align-items-center">
                    <div class="summary-chip text-center">
                        <div class="small text-white-50">Total Kelas</div>
                        <div class="fs-5 fw-bold">{{ $totalKelasAktif }}</div>
                    </div>
                    <div class="summary-chip text-center">
                        <div class="small text-white-50">Total SKS</div>
                        <div class="fs-5 fw-bold text-warning">{{ $totalSksAktif }} SKS</div>
                    </div>
                    <a href="{{ route('mahasiswa.kelas.index') }}" class="btn btn-warning fw-semibold rounded-3 px-3 py-2 shadow-sm ms-lg-1">
                        <i class="bi bi-plus-circle-fill me-1"></i> Tambah Kelas
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Tabel Kelas Aktif --}}
    <div class="card card-modern overflow-hidden">
        <div class="card-header bg-white border-bottom px-4 py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-journal-check text-danger me-2"></i>Daftar Kelas Terdaftar
                </h5>
                <small class="text-muted">Menampilkan kelas dengan status <strong>aktif</strong></small>
            </div>
            @if($totalKelasAktif > 0)
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                    <i class="bi bi-shield-check me-1"></i> {{ $totalKelasAktif }} Kelas Aktif &bull; {{ $totalSksAktif }} SKS
                </span>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-modern mb-0">
                <thead>
                    <tr>
                        <th style="width: 55px;" class="text-center">#</th>
                        <th>Mata Kuliah &amp; Kelas</th>
                        <th class="text-center">SKS</th>
                        <th>Dosen Pengampu</th>
                        <th>Jadwal &amp; Ruang</th>
                        <th>Tanggal Ambil</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($krsAktif as $index => $item)
                        @php
                            $kelas = $item->kelas;
                            $mk = $kelas->mataKuliah ?? null;
                            $dosen = $kelas->dosen ?? null;

                            $namaMk = $mk->nama_mk ?? $mk->nama ?? '-';
                            $kodeMk = $mk->kode_mk ?? $mk->kode ?? '';
                            $sks = $mk->sks ?? '-';
                            $namaDosen = $dosen->nama ?? $dosen->nama_dosen ?? '-';
                            $kodeKelas = $kelas->kode_kelas ?? '-';
                            $hari = $kelas->hari ?? '-';
                            $jamMulai = !empty($kelas->jam_mulai) ? substr($kelas->jam_mulai, 0, 5) : '-';
                            $jamSelesai = !empty($kelas->jam_selesai) ? substr($kelas->jam_selesai, 0, 5) : '-';
                            $ruang = $kelas->ruang ?? '-';
                            $tglAmbil = $item->tanggal_ambil
                                ? \Carbon\Carbon::parse($item->tanggal_ambil)->format('d M Y, H:i')
                                : '-';
                        @endphp
                        <tr>
                            <td class="text-center fw-semibold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ $namaMk }}
                                    <span class="badge bg-dark text-white ms-1">{{ $kodeKelas }}</span>
                                </div>
                                <small class="text-muted">{{ $kodeMk }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">
                                    {{ $sks }}
                                </span>
                            </td>
                            <td class="fw-medium">{{ $namaDosen }}</td>
                            <td>
                                <div class="small fw-semibold text-dark">
                                    <i class="bi bi-calendar-event text-danger me-1"></i>{{ $hari }}, {{ $jamMulai }} - {{ $jamSelesai }}
                                </div>
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt me-1"></i>Ruang {{ $ruang }}
                                </small>
                            </td>
                            <td>
                                <span class="small text-muted">
                                    <i class="bi bi-clock-history me-1"></i>{{ $tglAmbil }}
                                </span>
                            </td>
                            <td class="text-end">
                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm rounded-3 px-3 fw-semibold btn-batal-trigger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalBatalKelas"
                                    data-action="{{ route('mahasiswa.kelas.batal', $kelas->id) }}"
                                    data-nama="{{ $namaMk }} ({{ $kodeKelas }})"
                                    data-jadwal="{{ $hari }}, {{ $jamMulai }} - {{ $jamSelesai }} &bull; Ruang {{ $ruang }}"
                                >
                                    <i class="bi bi-x-circle me-1"></i> Batal Kelas
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-journal-x fs-1 text-muted d-block mb-2"></i>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Kelas yang Diambil</h6>
                                <p class="text-muted small mb-3">Silakan pilih mata kuliah dan kelas yang tersedia pada halaman Daftar Kelas.</p>
                                <a href="{{ route('mahasiswa.kelas.index') }}" class="btn btn-simak px-4">
                                    <i class="bi bi-grid-1x2-fill me-1"></i> Lihat Daftar Kelas
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Pembatalan Kelas --}}
<div class="modal fade" id="modalBatalKelas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Pembatalan Kelas
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-2 text-muted">Anda yakin ingin membatalkan pengambilan kelas berikut?</p>
                <div class="p-3 rounded-3 bg-light border mb-3">
                    <div class="fw-bold text-dark" id="modalNamaKelas">-</div>
                    <div class="small text-muted mt-1" id="modalJadwalKelas">-</div>
                </div>
                <div class="d-flex align-items-center gap-2 small text-success fw-medium">
                    <i class="bi bi-arrow-repeat fs-6"></i>
                    <span>Kursi Anda akan langsung dikembalikan ke kuota kelas secara otomatis.</span>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">
                    Kembali
                </button>
                <form id="formBatalKelas" method="POST" action="" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger rounded-3 px-4 fw-semibold">
                        <i class="bi bi-trash3 me-1"></i> Ya, Batalkan Kelas
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modalBatal = document.getElementById('modalBatalKelas');
    if (modalBatal) {
        modalBatal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('formBatalKelas').action = btn.getAttribute('data-action');
            document.getElementById('modalNamaKelas').textContent = btn.getAttribute('data-nama');
            document.getElementById('modalJadwalKelas').innerHTML = btn.getAttribute('data-jadwal');
        });
    }
</script>
@endpush