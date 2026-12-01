@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa | SIMAK-NG UNUD')

@push('styles')
<style>
    .mhs-stat-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-radius: 14px;
        padding: 1.2rem 1.3rem;
        height: 100%;
    }

    .agenda-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-radius: 12px;
        padding: 1rem 1.15rem;
        height: 100%;
        transition: border-color 0.2s ease, transform 0.2s var(--spring);
    }

    .agenda-card:hover {
        border-color: var(--border-strong);
        transform: translateY(-2px);
    }
</style>
@endpush

@section('content')
@php
    $maxSks = 24;
    $sksPersen = min(100, round(($totalSks / $maxSks) * 100));
    $sisaSks = max(0, $maxSks - $totalSks);
    $namaMhs = $mahasiswa->nama ?? auth()->user()->name;
    $nimMhs = $mahasiswa->nim ?? '-';
    $prodiMhs = $mahasiswa->prodi ?? 'Universitas Udayana';
    $hariAktif = $kelasAktif->pluck('hari')->filter()->unique()->values();
@endphp

{{-- Header Mahasiswa Ringkas --}}
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <span class="badge bg-dark font-mono-num">{{ $nimMhs }}</span>
            <span class="small" style="color: var(--text-muted);">{{ $prodiMhs }} &middot; Angkatan {{ $mahasiswa->angkatan ?? '-' }}</span>
        </div>
        <h2 class="fw-bold mb-0" style="letter-spacing: -0.025em; font-size: 1.65rem;">
            {{ $namaMhs }}
        </h2>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-ghost-surface px-3">
            <i class="bi bi-check2-square me-1"></i> Kelola KRS
        </a>
        <a href="{{ route('mahasiswa.kelas.index') }}" class="btn btn-simak">
            <i class="bi bi-plus-lg me-1"></i> Ambil Kelas
        </a>
    </div>
</div>

{{-- Strip Ringkasan Studi --}}
<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="mhs-stat-card d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-semibold" style="color: var(--text-muted);">Beban Studi (SKS)</span>
                <span class="font-mono-num small fw-bold" style="color: var(--accent);">{{ $sksPersen }}%</span>
            </div>
            <div class="d-flex align-items-baseline gap-2 mb-2">
                <span class="font-mono-num fw-bold" style="font-size: 1.9rem; line-height: 1;">{{ $totalSks }}</span>
                <span class="small font-mono-num" style="color: var(--text-muted);">/ {{ $maxSks }} SKS Maksimal</span>
            </div>
            <div class="progress mb-2">
                <div class="progress-bar {{ $sksPersen >= 90 ? 'bg-danger' : ($sksPersen >= 65 ? 'bg-warning' : 'bg-success') }}" style="width: {{ $sksPersen }}%"></div>
            </div>
            <div class="small" style="color: var(--text-muted);">
                Tersisa <strong class="font-mono-num" style="color: var(--text-primary);">{{ $sisaSks }} SKS</strong> yang masih dapat diambil.
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="mhs-stat-card d-flex flex-column justify-content-between">
            <span class="small fw-semibold" style="color: var(--text-muted);">Kelas Aktif</span>
            <div class="font-mono-num fw-bold my-2" style="font-size: 1.9rem; line-height: 1;">{{ $jumlahKelas }}</div>
            <span class="small" style="color: var(--text-muted);">Semester berjalan</span>
        </div>
    </div>

    <div class="col-6 col-md-4">
        <div class="mhs-stat-card d-flex flex-column justify-content-between">
            <span class="small fw-semibold" style="color: var(--text-muted);">Status Pengisian</span>
            <div class="my-2">
                @if($jumlahKelas > 0)
                    <span class="badge bg-success-subtle rounded-pill px-3 py-2">
                        <i class="bi bi-check-circle-fill me-1"></i> KRS Terdaftar Aktif
                    </span>
                @else
                    <span class="badge bg-warning-subtle rounded-pill px-3 py-2">
                        <i class="bi bi-clock me-1"></i> Belum Mengambil Kelas
                    </span>
                @endif
            </div>
            <span class="small" style="color: var(--text-muted);">Validasi bentrok &amp; kuota aktif</span>
        </div>
    </div>
</div>

{{-- Jadwal Kelas Aktif dengan Filter Hari Geser + Mode Tabel/Agenda --}}
<div class="surface-panel overflow-hidden">
    <div class="p-3 p-md-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h5 class="fw-bold mb-0" style="font-size: 1.05rem;">Jadwal Kuliah Saya</h5>
            <small style="color: var(--text-muted);">Daftar kelas aktif yang sudah masuk KRS Anda</small>
        </div>

        @if($kelasAktif->count() > 0)
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="segmented-control" data-segmented id="mhsDayTabs">
                <div class="segmented-indicator"></div>
                <button type="button" class="segmented-btn active" data-day="all">Semua</button>
                @foreach($hariAktif as $h)
                    <button type="button" class="segmented-btn" data-day="{{ strtolower($h) }}">{{ $h }}</button>
                @endforeach
            </div>

            <div class="segmented-control" data-segmented id="mhsViewTabs">
                <div class="segmented-indicator"></div>
                <button type="button" class="segmented-btn active" data-view="table" title="Tabel"><i class="bi bi-list-ul"></i></button>
                <button type="button" class="segmented-btn" data-view="agenda" title="Kartu Agenda"><i class="bi bi-grid"></i></button>
            </div>
        </div>
        @endif
    </div>

    {{-- Mode Tabel --}}
    <div id="mhsTableContainer" class="table-responsive">
        <table class="table table-hover table-modern">
            <thead>
                <tr>
                    <th>Mata Kuliah</th>
                    <th>Kelas</th>
                    <th class="text-center">SKS</th>
                    <th>Hari &amp; Waktu</th>
                    <th>Ruangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelasAktif as $kelas)
                    @php
                        $jamMulai = $kelas->jam_mulai ? substr($kelas->jam_mulai, 0, 5) : '-';
                        $jamSelesai = $kelas->jam_selesai ? substr($kelas->jam_selesai, 0, 5) : '-';
                    @endphp
                    <tr class="mhs-schedule-item" data-day="{{ strtolower($kelas->hari ?? '') }}">
                        <td>
                            <div class="fw-semibold">{{ $kelas->mataKuliah->nama ?? '-' }}</div>
                            <div class="small font-mono-num" style="color: var(--text-muted); font-size: 0.75rem;">
                                {{ $kelas->mataKuliah->kode ?? '' }}
                            </div>
                        </td>
                        <td><span class="badge bg-dark font-mono-num">{{ $kelas->kode_kelas ?? '-' }}</span></td>
                        <td class="text-center font-mono-num fw-semibold">{{ $kelas->mataKuliah->sks ?? '-' }}</td>
                        <td>
                            <span class="fw-medium">{{ $kelas->hari }}</span>
                            <span class="font-mono-num small ms-1" style="color: var(--text-muted);">{{ $jamMulai }}–{{ $jamSelesai }}</span>
                        </td>
                        <td class="small">{{ $kelas->ruang ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <p class="mb-3 small" style="color: var(--text-muted);">Belum ada mata kuliah yang diambil.</p>
                            <a href="{{ route('mahasiswa.kelas.index') }}" class="btn btn-simak btn-sm px-3">
                                <i class="bi bi-plus-lg me-1"></i> Mulai Ambil Kelas
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mode Kartu Agenda --}}
    <div id="mhsAgendaContainer" class="p-3 p-md-4 d-none">
        <div class="row g-3">
            @foreach($kelasAktif as $kelas)
                @php
                    $jamMulai = $kelas->jam_mulai ? substr($kelas->jam_mulai, 0, 5) : '-';
                    $jamSelesai = $kelas->jam_selesai ? substr($kelas->jam_selesai, 0, 5) : '-';
                @endphp
                <div class="col-md-6 col-xl-4 mhs-schedule-item" data-day="{{ strtolower($kelas->hari ?? '') }}">
                    <div class="agenda-card d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-dark font-mono-num">{{ $kelas->kode_kelas ?? '-' }}</span>
                                <span class="badge bg-primary-subtle font-mono-num">{{ $kelas->mataKuliah->sks ?? '-' }} SKS</span>
                            </div>
                            <div class="fw-bold mb-1">{{ $kelas->mataKuliah->nama ?? '-' }}</div>
                            <div class="small font-mono-num mb-3" style="color: var(--text-muted);">{{ $kelas->mataKuliah->kode ?? '' }}</div>
                        </div>
                        <div class="pt-2 border-top d-flex justify-content-between small font-mono-num" style="color: var(--text-secondary); font-size: 0.78rem;">
                            <span>{{ $kelas->hari }}, {{ $jamMulai }}–{{ $jamSelesai }}</span>
                            <span>{{ $kelas->ruang ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const tableBox = document.getElementById('mhsTableContainer');
        const agendaBox = document.getElementById('mhsAgendaContainer');

        document.querySelectorAll('#mhsDayTabs .segmented-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const day = btn.dataset.day;
                document.querySelectorAll('.mhs-schedule-item').forEach(el => {
                    el.classList.toggle('d-none', day !== 'all' && el.dataset.day !== day);
                });
            });
        });

        document.querySelectorAll('#mhsViewTabs .segmented-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.view;
                tableBox?.classList.toggle('d-none', mode !== 'table');
                agendaBox?.classList.toggle('d-none', mode !== 'agenda');
            });
        });
    })();
</script>
@endpush