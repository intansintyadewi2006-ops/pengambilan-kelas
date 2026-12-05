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
        min-height: 0;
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

    .enroll-form {
        flex-shrink: 0;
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
    $kelasAktifList = $mahasiswa
        ? $mahasiswa->kelasAktif()->with('mataKuliah')->get()
        : collect();

    $kelasDiambilIds = $kelasAktifList->pluck('id')->toArray();
    $mkDiambilIds = $kelasAktifList->pluck('mata_kuliah_id')->filter()->unique()->toArray();
    $totalSksDiambil = $kelasAktifList->sum(fn ($k) => (int) ($k->mataKuliah->sks ?? 0));
    $maxSks = 24;
    $persenSks = min(100, round(($totalSksDiambil / $maxSks) * 100));

    $kelasByMk = $kelas->groupBy('mata_kuliah_id');
    $mkSemuaPenuhIds = $kelasByMk->filter(function ($group) {
        return $group->isNotEmpty() && $group->every(function ($k) {
            return (int) ($k->kuota ?? 0) > 0 && (int) ($k->terisi ?? 0) >= (int) ($k->kuota ?? 0);
        });
    })->keys()->toArray();

    $permohonanSaya = $mahasiswa
        ? \App\Models\PermohonanKelas::with(['kelas.mataKuliah'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->get()
        : collect();

    $permohonanByMk = $permohonanSaya->groupBy(fn ($p) => $p->kelas->mata_kuliah_id ?? 0);

    $totalTersedia = $kelas->filter(fn ($k) => (int) ($k->terisi ?? 0) < (int) ($k->kuota ?? 0))->count();
    $totalPenuh = $kelas->count() - $totalTersedia;
    $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $hariTersedia = $kelas->pluck('hari')->filter()->unique()->values()->toArray();
@endphp

{{-- Header Editorial Ringkas --}}
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
    <div>
        <div class="small font-mono-num mb-1" style="color: var(--text-muted);">
            KATALOG KRS &bull; {{ $totalTersedia }} TERSEDIA &middot; {{ $totalPenuh }} PENUH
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
                    @foreach($permohonanSaya as $p)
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
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Flexible Toolbar --}}
<div class="toolbar-panel mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="segmented-control" data-segmented id="kelasStatusTabs">
            <div class="segmented-indicator"></div>
            <button type="button" class="segmented-btn active" data-filter="all">Semua ({{ $kelas->count() }})</button>
            <button type="button" class="segmented-btn" data-filter="tersedia">Tersedia</button>
            <button type="button" class="segmented-btn" data-filter="hampir">Hampir Penuh</button>
            <button type="button" class="segmented-btn" data-filter="penuh">Penuh</button>
        </div>

        <select id="kelasFilterHari" class="form-select form-select-sm" style="width: 142px; height: 36px;">
            <option value="">Semua Hari</option>
            @foreach($daftarHari as $hari)
                @if(in_array($hari, $hariTersedia))
                    <option value="{{ strtolower($hari) }}">{{ $hari }}</option>
                @endif
            @endforeach
        </select>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="input-group" style="width: 235px;">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" id="kelasSearchInput" class="form-control form-control-sm" placeholder="Cari MK, kode, dosen...">
        </div>

        <button type="button" id="kelasResetBtn" class="icon-action-btn" title="Reset Semua Filter">
            <i class="bi bi-arrow-counterclockwise"></i>
        </button>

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
        @forelse($kelas as $item)
            @php
                $terisi = (int) ($item->terisi ?? 0);
                $kuota = (int) ($item->kuota ?? 0);
                $sisa = max(0, $kuota - $terisi);
                $persen = $kuota > 0 ? min(100, round(($terisi / $kuota) * 100)) : 0;
                $isPenuh = $kuota > 0 && $terisi >= $kuota;
                $isHampir = !$isPenuh && $persen >= 70;
                $sudahDiambil = in_array($item->id, $kelasDiambilIds);
                $sudahAmbilMk = in_array($item->mata_kuliah_id, $mkDiambilIds);
                $semuaParalelPenuh = in_array($item->mata_kuliah_id, $mkSemuaPenuhIds);
                $permohonanMk = ($permohonanByMk[$item->mata_kuliah_id] ?? collect())->first();

                if ($isPenuh) {
                    $barClass = 'bg-danger';
                    $badgeClass = 'bg-danger';
                    $dotColor = 'var(--accent)';
                    $statusLabel = 'Penuh';
                    $statusKey = 'penuh';
                } elseif ($isHampir) {
                    $barClass = 'bg-warning';
                    $badgeClass = 'bg-warning-subtle';
                    $dotColor = 'var(--gold)';
                    $statusLabel = "Sisa {$sisa}";
                    $statusKey = 'hampir';
                } else {
                    $barClass = 'bg-success';
                    $badgeClass = 'bg-success-subtle';
                    $dotColor = 'var(--emerald)';
                    $statusLabel = "Tersedia ({$sisa})";
                    $statusKey = 'tersedia';
                }

                $namaMk = $item->mataKuliah->nama ?? '-';
                $kodeMk = $item->mataKuliah->kode ?? '';
                $sks = $item->mataKuliah->sks ?? '-';
                $namaDosen = $item->dosen->nama ?? '-';
                $jamMulai = $item->jam_mulai ? substr($item->jam_mulai, 0, 5) : '-';
                $jamSelesai = $item->jam_selesai ? substr($item->jam_selesai, 0, 5) : '-';
                $searchData = strtolower("$namaMk $kodeMk {$item->kode_kelas} $namaDosen {$item->hari} {$item->ruang}");
            @endphp

            <div class="col-md-6 col-xl-4 kelas-filter-item"
                 data-search="{{ $searchData }}"
                 data-hari="{{ strtolower($item->hari ?? '') }}"
                 data-status="{{ $statusKey }}"
                 data-full="{{ $isPenuh ? '1' : '0' }}">
                <div class="enroll-card {{ $isPenuh ? 'is-full' : ($sudahDiambil ? 'is-taken' : '') }}">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            <span class="badge bg-dark font-mono-num">{{ $item->kode_kelas }}</span>
                            <span class="badge bg-primary-subtle font-mono-num">{{ $sks }} SKS</span>
                            @if($sudahDiambil)
                                <span class="badge bg-success-subtle font-mono-num">
                                    <i class="bi bi-check2 me-1"></i>Di KRS
                                </span>
                            @endif
                        </div>

                        <span class="badge {{ $badgeClass }} rounded-pill px-2.5 py-1 d-inline-flex align-items-center gap-1">
                            <span class="quota-dot" data-dot-color="{{ $dotColor }}"></span>
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div class="fw-bold mb-1" style="font-size: 1rem; line-height: 1.35;">{{ $namaMk }}</div>
                    <div class="small mb-3" style="color: var(--text-secondary);">
                        <span class="font-mono-num" style="color: var(--text-muted);">{{ $kodeMk }}</span>
                        &middot; {{ $namaDosen }}
                    </div>

                    <div class="schedule-chip mb-3">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span><i class="bi bi-calendar3 me-1"></i>{{ $item->hari }}</span>
                            <span class="font-mono-num fw-semibold" style="color: var(--text-primary);">{{ $jamMulai }}–{{ $jamSelesai }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span><i class="bi bi-geo-alt me-1"></i>Ruang</span>
                            <span class="fw-medium" style="color: var(--text-primary);">{{ $item->ruang ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="mt-auto mb-3">
                        <div class="d-flex justify-content-between font-mono-num mb-1" style="font-size: 0.76rem;">
                            <span style="color: var(--text-secondary);">{{ $terisi }}/{{ $kuota }} Kursi</span>
                            <span data-pct-color="{{ $isPenuh ? 'var(--accent)' : 'var(--text-muted)' }}" style="font-weight: 600;">{{ $persen }}%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar {{ $barClass }}" role="progressbar" data-bar-width="{{ $persen }}"></div>
                        </div>
                    </div>

                    <form action="{{ route('mahasiswa.kelas.ambil', $item->id) }}" method="POST" class="m-0 enroll-form">
                        @csrf
                        @if($isPenuh && $semuaParalelPenuh && !$sudahAmbilMk)
                            <div class="small text-danger mb-2 fw-semibold">Semua kelas penuh</div>
                            @if($permohonanMk)
                                <button type="button" class="btn btn-enroll-full w-100 py-2" disabled>
                                    Status: {{ strtoupper($permohonanMk->status) }}
                                </button>
                            @else
                                <button type="button" class="btn btn-simak w-100 py-2" data-bs-toggle="modal" data-bs-target="#modalPermohonanGrid{{ $item->id }}">
                                    <i class="bi bi-send me-1"></i> Ajukan Permohonan
                                </button>
                            @endif
                        @elseif($isPenuh)
                            <button type="button" class="btn btn-enroll-full w-100 py-2" disabled>
                                <i class="bi bi-lock-fill me-1"></i> Kuota Penuh
                            </button>
                        @elseif($sudahDiambil)
                            <button type="submit" class="btn btn-enroll-taken w-100 py-2">
                                <i class="bi bi-check-circle-fill me-1"></i> Sudah Diambil
                            </button>
                        @else
                            <button type="submit" class="btn btn-simak w-100 py-2">
                                <i class="bi bi-plus-lg me-1"></i> Ambil Kelas
                            </button>
                        @endif
                    </form>
                </div>
            </div>

            @if($isPenuh && $semuaParalelPenuh && !$sudahAmbilMk && !$permohonanMk)
                <div class="modal fade" id="modalPermohonanGrid{{ $item->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <form method="POST" action="{{ route('mahasiswa.permohonan.store', $item->id) }}" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h6 class="modal-title fw-bold">Ajukan Permohonan &mdash; {{ $namaMk }} ({{ $item->kode_kelas }})</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-start">
                                <p class="small mb-2" style="color: var(--text-secondary);">
                                    Semua kelas paralel untuk mata kuliah ini penuh. Tuliskan alasan permohonan Anda (wajib):
                                </p>
                                <textarea name="alasan" class="form-control" rows="3" minlength="10" maxlength="500" required placeholder="Tuliskan alasan permohonan Anda..."></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-ghost-surface btn-sm" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-simak btn-sm">Kirim Permohonan</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-12">
                <div class="surface-panel p-5 text-center" style="color: var(--text-muted);">
                    <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                    <div class="fw-semibold" style="color: var(--text-primary);">Belum ada kelas dibuka</div>
                </div>
            </div>
        @endforelse
    </div>
</div>

{{-- ================= MODE 2: COMPACT / COMFORT TABLE VIEW ================= --}}
<div id="kelasTableView" class="surface-panel overflow-hidden d-none">
    <div class="table-responsive">
        <table class="table table-hover table-modern">
            <thead>
                <tr>
                    <th>Mata Kuliah &amp; Kelas</th>
                    <th>Dosen Pengampu</th>
                    <th>Jadwal &amp; Ruang</th>
                    <th style="min-width: 190px;">Kuota</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 185px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $item)
                    @php
                        $terisi = (int) ($item->terisi ?? 0);
                        $kuota = (int) ($item->kuota ?? 0);
                        $sisa = max(0, $kuota - $terisi);
                        $persen = $kuota > 0 ? min(100, round(($terisi / $kuota) * 100)) : 0;
                        $isPenuh = $kuota > 0 && $terisi >= $kuota;
                        $isHampir = !$isPenuh && $persen >= 70;
                        $sudahDiambil = in_array($item->id, $kelasDiambilIds);
                        $sudahAmbilMk = in_array($item->mata_kuliah_id, $mkDiambilIds);
                        $semuaParalelPenuh = in_array($item->mata_kuliah_id, $mkSemuaPenuhIds);
                        $permohonanMk = ($permohonanByMk[$item->mata_kuliah_id] ?? collect())->first();

                        if ($isPenuh) {
                            $barClass = 'bg-danger';
                            $badgeClass = 'bg-danger';
                            $statusLabel = 'Penuh';
                            $statusKey = 'penuh';
                        } elseif ($isHampir) {
                            $barClass = 'bg-warning';
                            $badgeClass = 'bg-warning-subtle';
                            $statusLabel = "Sisa {$sisa}";
                            $statusKey = 'hampir';
                        } else {
                            $barClass = 'bg-success';
                            $badgeClass = 'bg-success-subtle';
                            $statusLabel = "Tersedia ({$sisa})";
                            $statusKey = 'tersedia';
                        }

                        $namaMk = $item->mataKuliah->nama ?? '-';
                        $kodeMk = $item->mataKuliah->kode ?? '';
                        $sks = $item->mataKuliah->sks ?? '-';
                        $namaDosen = $item->dosen->nama ?? '-';
                        $jamMulai = $item->jam_mulai ? substr($item->jam_mulai, 0, 5) : '-';
                        $jamSelesai = $item->jam_selesai ? substr($item->jam_selesai, 0, 5) : '-';
                        $searchData = strtolower("$namaMk $kodeMk {$item->kode_kelas} $namaDosen {$item->hari} {$item->ruang}");
                    @endphp
                    <tr class="kelas-filter-item"
                        data-search="{{ $searchData }}"
                        data-hari="{{ strtolower($item->hari ?? '') }}"
                        data-status="{{ $statusKey }}"
                        data-full="{{ $isPenuh ? '1' : '0' }}">
                        <td>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="fw-semibold">{{ $namaMk }}</span>
                                <span class="badge bg-dark font-mono-num">{{ $item->kode_kelas }}</span>
                                @if($sudahDiambil)
                                    <span class="badge bg-success-subtle font-mono-num">Di KRS</span>
                                @endif
                            </div>
                            <div class="small font-mono-num" style="color: var(--text-muted); font-size: 0.75rem;">
                                {{ $kodeMk }} &middot; {{ $sks }} SKS
                            </div>
                        </td>
                        <td class="small">{{ $namaDosen }}</td>
                        <td>
                            <div class="small fw-medium">{{ $item->hari }}</div>
                            <div class="font-mono-num" style="color: var(--text-muted); font-size: 0.75rem;">
                                {{ $jamMulai }}–{{ $jamSelesai }} &middot; {{ $item->ruang ?? '-' }}
                            </div>
                        </td>
                        <td>
                            <div class="d-flex justify-content-between font-mono-num mb-1" style="font-size: 0.75rem;">
                                <span>{{ $terisi }}/{{ $kuota }}</span>
                                <span style="color: var(--text-muted);">{{ $persen }}%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar {{ $barClass }}" data-bar-width="{{ $persen }}"></div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $badgeClass }} rounded-pill px-2.5 py-1">{{ $statusLabel }}</span>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('mahasiswa.kelas.ambil', $item->id) }}" method="POST" class="m-0 enroll-form">
                                @csrf
                                @if($isPenuh && $semuaParalelPenuh && !$sudahAmbilMk)
                                    @if($permohonanMk)
                                        <button type="button" class="btn btn-enroll-full btn-sm px-2" disabled>
                                            {{ ucfirst($permohonanMk->status) }}
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-simak btn-sm px-2" data-bs-toggle="modal" data-bs-target="#modalPermohonanTbl{{ $item->id }}">
                                            Ajukan
                                        </button>
                                    @endif
                                @elseif($isPenuh)
                                    <button type="button" class="btn btn-enroll-full btn-sm px-3" disabled>
                                        <i class="bi bi-lock-fill me-1"></i>Penuh
                                    </button>
                                @elseif($sudahDiambil)
                                    <button type="submit" class="btn btn-enroll-taken btn-sm px-3">
                                        <i class="bi bi-check2 me-1"></i>Diambil
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-simak btn-sm px-3">
                                        <i class="bi bi-plus-lg me-1"></i>Ambil
                                    </button>
                                @endif

                                @if($sudahDiambil)
                                    <button type="submit" class="btn btn-enroll-taken w-100 py-2">
                                        <i class="bi bi-check-circle-fill me-1"></i> Sudah Diambil
                                    </button>
                                @elseif(!empty($item->bentrokDengan))
                                    <button type="button" class="btn btn-outline-warning w-100 py-2" disabled>
                                        Bentrok dengan {{ $item->bentrokDengan->mataKuliah->nama ?? 'kelas lain' }}
                                    </button>
                                @elseif($isPenuh && $semuaParalelPenuh && !$sudahAmbilMk)
                                    <div class="small text-danger mb-2 fw-semibold">Semua kelas penuh</div>
                                    @if($permohonanMk)
                                        <button type="button" class="btn btn-enroll-full w-100 py-2" disabled>
                                            Status: {{ strtoupper($permohonanMk->status) }}
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-simak w-100 py-2" data-bs-toggle="modal" data-bs-target="#modalPermohonanGrid{{ $item->id }}">
                                            <i class="bi bi-send me-1"></i> Ajukan Permohonan
                                        </button>
                                    @endif
                                @elseif($isPenuh)
                                    <button type="button" class="btn btn-enroll-full w-100 py-2" disabled>
                                        <i class="bi bi-lock-fill me-1"></i> Kuota Penuh
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-simak w-100 py-2">
                                        <i class="bi bi-plus-lg me-1"></i> Ambil Kelas
                                    </button>
                                @endif
                            </form>

                            @if($isPenuh && $semuaParalelPenuh && !$sudahAmbilMk && !$permohonanMk)
                                <div class="modal fade text-start" id="modalPermohonanTbl{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="POST" action="{{ route('mahasiswa.permohonan.store', $item->id) }}" class="modal-content">
                                            @csrf
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold">Ajukan Permohonan &mdash; {{ $namaMk }} ({{ $item->kode_kelas }})</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="small mb-2" style="color: var(--text-secondary);">
                                                    Semua kelas paralel untuk mata kuliah ini penuh. Tuliskan alasan permohonan Anda (wajib):
                                                </p>
                                                <textarea name="alasan" class="form-control" rows="3" minlength="10" maxlength="500" required placeholder="Tuliskan alasan permohonan Anda..."></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-ghost-surface btn-sm" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-simak btn-sm">Kirim Permohonan</button>
                                            </div>

                                            <form action="{{ route('mahasiswa.kelas.ambil', $item->id) }}" method="POST" class="mt-3">
                                            @csrf
                                            @if($isPenuh && $semuaParalelPenuh && !$sudahAmbilMk)
                                                @if($permohonanMk)
                                                    <button type="button" class="btn btn-secondary w-100" disabled>
                                                        Status: {{ strtoupper($permohonanMk->status) }}
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalPermohonanGrid{{ $item->id }}">
                                                        Ajukan Permohonan
                                                    </button>
                                                @endif
                                            @elseif($isPenuh)
                                                <button type="button" class="btn btn-secondary w-100" disabled>Kuota Penuh</button>
                                            @elseif($sudahDiambil)
                                                <button type="submit" class="btn btn-success w-100">Sudah Diambil</button>
                                            @else
                                                <button type="submit" class="btn btn-primary w-100">Ambil Kelas</button>
                                            @endif
                                        </form>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color: var(--text-muted);">
                            Belum ada kelas dibuka.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Empty Filter State --}}
<div id="kelasEmptyFilter" class="surface-panel p-5 text-center d-none mt-3" style="color: var(--text-muted);">
    <i class="bi bi-funnel fs-2 d-block mb-2"></i>
    <div class="fw-semibold mb-1" style="color: var(--text-primary);">Tidak ada kelas yang cocok</div>
    <p class="small mb-3">Ubah kata kunci pencarian atau reset filter untuk melihat seluruh kelas.</p>
    <button type="button" id="kelasEmptyResetBtn" class="btn btn-ghost-surface btn-sm px-3">
        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
    </button>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('[data-sks-width]').forEach(el => {
            el.style.width = el.dataset.sksWidth + '%';
        });

        let currentFilter = 'all';
        const searchInput = document.getElementById('kelasSearchInput');
        const hariSelect = document.getElementById('kelasFilterHari');
        const resetBtn = document.getElementById('kelasResetBtn');
        const emptyResetBtn = document.getElementById('kelasEmptyResetBtn');
        const gridView = document.getElementById('kelasGridView');
        const tableView = document.getElementById('kelasTableView');
        const emptyState = document.getElementById('kelasEmptyFilter');
        const statusButtons = document.querySelectorAll('#kelasStatusTabs .segmented-btn');
        const viewButtons = document.querySelectorAll('#kelasViewTabs .segmented-btn');

        function applyFilters() {
            const q = (searchInput?.value || '').toLowerCase().trim();
            const hari = hariSelect?.value || '';
            const activeScope = tableView.classList.contains('d-none') ? gridView : tableView;
            let visibleCount = 0;

            document.querySelectorAll('.kelas-filter-item').forEach(el => {
                const matchSearch = !q || el.dataset.search.includes(q);
                const matchHari = !hari || el.dataset.hari === hari;

                let matchStatus = true;
                if (currentFilter === 'tersedia') {
                    matchStatus = el.dataset.full === '0';
                } else if (currentFilter === 'hampir') {
                    matchStatus = el.dataset.status === 'hampir';
                } else if (currentFilter === 'penuh') {
                    matchStatus = el.dataset.full === '1';
                }

                const show = matchSearch && matchHari && matchStatus;
                el.classList.toggle('d-none', !show);
                if (show && activeScope.contains(el)) visibleCount++;
            });

            const totalInScope = activeScope.querySelectorAll('.kelas-filter-item').length;
            emptyState?.classList.toggle('d-none', totalInScope === 0 || visibleCount > 0);
        }

        statusButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                currentFilter = btn.dataset.filter;
                applyFilters();
            });
        });

        viewButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.view;
                gridView.classList.toggle('d-none', mode !== 'grid');
                tableView.classList.toggle('d-none', mode !== 'table');
                localStorage.setItem('simak_mhs_kelas_view', mode);
                applyFilters();
            });
        });

        const savedView = localStorage.getItem('simak_mhs_kelas_view');
        if (savedView === 'table') {
            const tableTabBtn = document.querySelector('#kelasViewTabs .segmented-btn[data-view="table"]');
            tableTabBtn?.click();
        }

        function resetAllFilters() {
            if (searchInput) searchInput.value = '';
            if (hariSelect) hariSelect.value = '';
            currentFilter = 'all';
            document.querySelector('#kelasStatusTabs .segmented-btn[data-filter="all"]')?.click();
            applyFilters();
        }

        searchInput?.addEventListener('input', applyFilters);
        hariSelect?.addEventListener('change', applyFilters);
        resetBtn?.addEventListener('click', resetAllFilters);
        emptyResetBtn?.addEventListener('click', resetAllFilters);

        document.querySelectorAll('.enroll-form').forEach(form => {
            form.addEventListener('submit', function () {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';
                }
            });
        });

        document.querySelectorAll('[data-dot-color]').forEach(el => {
            el.style.background = el.dataset.dotColor;
        });

        document.querySelectorAll('[data-pct-color]').forEach(el => {
            el.style.color = el.dataset.pctColor;
        });

        document.querySelectorAll('[data-bar-width]').forEach(el => {
            el.style.width = el.dataset.barWidth + '%';
        });
    })();
</script>
@endpush