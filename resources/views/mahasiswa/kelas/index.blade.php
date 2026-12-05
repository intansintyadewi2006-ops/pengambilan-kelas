@extends('layouts.app')

@section('title', 'Ambil Kelas | SIMAK-NG UNUD')

@push('styles')
<style>
    .sks-mini-pill {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-radius: 12px;
        padding: 0.48rem 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
    }

    .toolbar-panel {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-radius: 14px;
        padding: 0.9rem 1.05rem;
    }

    .enroll-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-radius: 14px;
        padding: 1.25rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
        transition: border-color 0.2s ease, transform 0.22s var(--spring), box-shadow 0.22s ease;
    }

    .enroll-card:hover {
        border-color: var(--border-strong);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .enroll-card.is-full {
        border-color: var(--accent-border);
        opacity: 0.92;
    }

    .enroll-card.is-taken {
        border-color: rgba(16, 185, 129, 0.35);
    }

    .schedule-chip {
        background: var(--bg-elevated);
        border: 1px solid var(--border-hairline);
        border-radius: 10px;
        padding: 0.6rem 0.8rem;
        font-size: 0.79rem;
        color: var(--text-secondary);
        display: flex;
        flex-direction: column;
        gap: 0.28rem;
    }

    .btn-enroll-full {
        background: var(--bg-elevated) !important;
        border: 1px solid var(--border-hairline) !important;
        color: var(--text-muted) !important;
        cursor: not-allowed;
    }

    .btn-enroll-taken {
        background: var(--emerald-soft) !important;
        border: 1px solid rgba(16, 185, 129, 0.32) !important;
        color: var(--emerald) !important;
    }

    .btn-enroll-taken:hover {
        background: rgba(16, 185, 129, 0.22) !important;
        color: var(--emerald) !important;
    }

    .quota-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
@php
    $mahasiswa = \App\Models\Mahasiswa::where('user_id', auth()->id())->first();
    $kelasAktifList =$mahasiswa
        ? $mahasiswa->kelasAktif()->with('mataKuliah')->get()
        : collect();

    $kelasDiambilIds =$kelasAktifList->pluck('id')->toArray();
    $mkDiambilIds =$kelasAktifList->pluck('mata_kuliah_id')->filter()->unique()->toArray();
    $totalSksDiambil =$kelasAktifList->sum(fn ($k) => (int) ($k->mataKuliah->sks ?? 0));
    $maxSks = 24;
    $persenSks = min(100, round(($totalSksDiambil / $maxSks) * 100));

    // Kelompokkan kelas per mata kuliah untuk cek apakah seluruh kelas paralel (A, B, C, dst.) penuh
    $kelasByMk = $kelas->groupBy('mata_kuliah_id');$mkSemuaPenuhIds = $kelasByMk->filter(function ($group) {
        return $group->isNotEmpty() && $group->every(function ($k) {
            return (int) ($k->kuota ?? 0) > 0 && (int) ($k->terisi ?? 0) >= (int) ($k->kuota ?? 0);
        });
    })->keys()->toArray();

    // Riwayat permohonan mahasiswa ini
    $permohonanSaya =$mahasiswa
        ? \App\Models\PermohonanKelas::with(['kelas.mataKuliah'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->get()
        : collect();

    $permohonanByMk =$permohonanSaya->groupBy(fn ($p) =>$p->kelas->mata_kuliah_id ?? 0);

    $totalTersedia = $kelas->filter(fn ($k) => (int) ($k->terisi ?? 0) < (int) ($k->kuota ?? 0))->count();
    $totalPenuh = $kelas->count() -$totalTersedia;
    $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $hariTersedia =$kelas->pluck('hari')->filter()->unique()->values()->toArray();
@endphp

{{-- Header Editorial Ringkas --}}
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
    <div>
        <div class="small font-mono-num mb-1" style="color: var(--text-muted);">
            KATALOG KRS &bull; {{ $totalTersedia }} TERSEDIA &middot; {{$totalPenuh }} PENUH
        </div>
        <h2 class="fw-bold mb-1" style="letter-spacing: -0.025em; font-size: 1.65rem;">
            Ambil Kelas
        </h2>
        <p class="mb-0 small" style="color: var(--text-secondary);">
            Validasi kuota penuh, jadwal bentrok, dan mata kuliah ganda berjalan otomatis saat memilih kelas.
        </p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sks-mini-pill">
            <div style="line-height: 1.15;">
                <div style="font-size: 0.67rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Beban SKS</div>
                <div class="font-mono-num fw-bold small">
                    {{ $totalSksDiambil }}<span style="color: var(--text-muted);">/{{ $maxSks }}</span>
                </div>
            </div>
            <div class="progress" style="width: 64px; height: 6px !important;">
                <div class="progress-bar {{ $totalSksDiambil >= 22 ? 'bg-danger' : ($totalSksDiambil >= 16 ? 'bg-warning' : 'bg-success') }}"
                    data-sks-width="{{ $persenSks }}"></div>
            </div>
        </div>

        <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-ghost-surface px-3">
            <i class="bi bi-check2-square me-1"></i> Kelas Saya
            <span class="badge bg-dark font-mono-num ms-1">{{ count($kelasDiambilIds) }}</span>
        </a>
    </div>
</div>

{{-- Status Permohonan Kelas Penuh Mahasiswa --}}
@if($permohonanSaya->isNotEmpty())
    <div class="surface-panel p-3 p-md-4 mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-0">Status Permohonan Kelas Penuh Saya</h6>
                <small style="color: var(--text-muted);">Jika disetujui admin, kelas otomatis masuk ke menu Kelas Saya.</small>
            </div>
            <span class="badge bg-secondary-subtle font-mono-num">{{ $permohonanSaya->count() }} Permohonan</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-modern">
                <thead>
                    <tr>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permohonanSaya as$p)
                        <tr>
                            <td class="fw-semibold small">{{ $p->kelas->mataKuliah->nama ?? '-' }}</td>
                            <td><span class="badge bg-dark font-mono-num">{{ $p->kelas->kode_kelas ?? '-' }}</span></td>
                            <td class="small" style="color: var(--text-secondary);">{{ $p->alasan }}</td>
                            <td>
                                @if($p->status === 'menunggu')
                                    <span class="badge bg-warning-subtle rounded-pill px-2.5 py-1">Menunggu</span>
                                @elseif($p->status === 'disetujui')
                                    <span class="badge bg-success-subtle rounded-pill px-2.5 py-1">Disetujui</span>
                                @else
                                    <span class="badge bg-danger-subtle rounded-pill px-2.5 py-1">Ditolak</span>
                                @endif
                            </td>
                            <td class="small" style="color: var(--text-muted);">{{ $p->catatan_admin ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- Alert Validation Error ($errors) --}}
@if($errors->any())
    <div class="alert alert-precision is-danger alert-dismissible fade show p-3 mb-4" role="alert">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-exclamation-octagon-fill fs-5 mt-1" style="color: var(--accent);"></i>
            <div class="flex-grow-1">
                <div class="fw-bold small mb-1">Pengambilan / Permohonan Kelas Gagal</div>
                <ul class="mb-0 ps-3 small" style="color: var(--text-secondary);">
                    @foreach($errors->all() as$error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Flexible Toolbar: Sliding Status Tabs + Search + Filter Hari + Grid/Table Switcher --}}
<div class="toolbar-panel mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div class="d-flex flex-wrap align-items-center gap-2">
        {{-- Sliding Segmented Filter Status --}}
        <div class="segmented-control" data-segmented id="kelasStatusTabs">
            <div class="segmented-indicator"></div>
            <button type="button" class="segmented-btn active" data-filter="all">Semua ({{ $kelas->count() }})</button>
            <button type="button" class="segmented-btn" data-filter="tersedia">Tersedia</button>
            <button type="button" class="segmented-btn" data-filter="hampir">Hampir Penuh</button>
            <button type="button" class="segmented-btn" data-filter="penuh">Penuh</button>
        </div>

        {{-- Filter Hari --}}
        <select id="kelasFilterHari" class="form-select form-select-sm" style="width: 142px; height: 36px;">
            <option value="">Semua Hari</option>
            @foreach($daftarHari as$hari)
                @if(in_array($hari,$hariTersedia))
                    <option value="{{ strtolower($hari) }}">{{ $hari }}</option>
                @endif
            @endforeach
        </select>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        {{-- Search --}}
        <div class="input-group" style="width: 235px;">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" id="kelasSearchInput" class="form-control form-control-sm" placeholder="Cari MK, kode, dosen...">
        </div>

        {{-- Reset Filter --}}
        <button type="button" id="kelasResetBtn" class="icon-action-btn" title="Reset Semua Filter">
            <i class="bi bi-arrow-counterclockwise"></i>
        </button>

        {{-- Sliding View Mode Toggle (Kartu vs Tabel) --}}
        <div class="segmented-control" data-segmented id="kelasViewTabs">
            <div class="segmented-indicator"></div>
            <button type="button" class="segmented-btn active" data-view="grid" title="Tampilan Kartu">
                <i class="bi bi-grid"></i>
            </button>
            <button type="button" class="segmented-btn" data-view="table" title="Tampilan Tabel">
                <i class="bi bi-list-ul"></i>
            </button>
        </div>
    </div>
</div>

{{-- ================= MODE 1: CARD GRID VIEW ================= --}}
<div id="kelasGridView">
    <div class="row g-3">
        @forelse($kelas as$item)
            @php
                $terisi = (int) ($item->terisi ?? 0);
                $kuota = (int) ($item->kuota ?? 0);
                $sisa = max(0, $kuota -$terisi);
                $persen =$kuota > 0 ? min(100, round(($terisi / $kuota) * 100)) : 0;
                $isPenuh =$kuota > 0 && $terisi >=$kuota;
                $isHampir = !$isPenuh &&$persen >= 70;
                $sudahDiambil = in_array($item->id, $kelasDiambilIds);$sudahAmbilMk = in_array($item->mata_kuliah_id,$mkDiambilIds);
                $semuaParalelPenuh = in_array($item->mata_kuliah_id, $mkSemuaPenuhIds);$permohonanMk = ($permohonanByMk[$item->mata_kuliah_id] ?? collect())->first();
        
@push('scripts')
<script>
    document.querySelectorAll('[data-sks-width]').forEach(el => {
        el.style.width = el.dataset.sksWidth + '%';
    });
</script>
@endpush