@extends('layouts.app')

@section('title', 'Dashboard Admin | SIMAK-NG UNUD')

@push('styles')
<style>
    .kpi-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-radius: 14px;
        padding: 1.15rem 1.25rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        text-decoration: none;
        color: var(--text-primary);
        position: relative;
        overflow: hidden;
        transition: border-color 0.2s ease, transform 0.22s var(--spring), box-shadow 0.22s ease;
    }

    .kpi-card:hover {
        border-color: var(--border-strong);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: var(--text-primary);
    }

    .kpi-card:active {
        transform: scale(0.985);
    }

    .kpi-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--text-muted);
    }

    .kpi-value {
        font-size: 1.95rem;
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.03em;
    }

    .kpi-icon-sm {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: var(--bg-elevated);
        border: 1px solid var(--border-hairline);
        color: var(--text-secondary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: color 0.2s ease, border-color 0.2s ease;
    }

    .kpi-card:hover .kpi-icon-sm {
        color: var(--accent);
        border-color: var(--accent-border);
    }

    .row-quick-edit {
        opacity: 0;
        transform: translateX(4px);
        transition: opacity 0.18s ease, transform 0.2s var(--spring);
    }

    tr:hover .row-quick-edit,
    .grid-kelas-card:hover .row-quick-edit {
        opacity: 1;
        transform: translateX(0);
    }

    @media (hover: none) {
        .row-quick-edit { opacity: 1; transform: none; }
    }

    .grid-kelas-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-radius: 14px;
        padding: 1.15rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: border-color 0.2s ease, transform 0.22s var(--spring), box-shadow 0.22s ease;
    }

    .grid-kelas-card:hover {
        border-color: var(--border-strong);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
</style>
@endpush

@section('content')
@php
    $totalKursi = $daftarKelas->sum(fn ($k) => (int) ($k->kuota ?? 0));
    $totalTerisi = $daftarKelas->sum(fn ($k) => (int) ($k->terisi ?? 0));
    $persenGlobal = $totalKursi > 0 ? round(($totalTerisi / $totalKursi) * 100) : 0;

    $kelasPenuhCount = $daftarKelas->filter(function ($k) {
        $t = (int) ($k->terisi ?? 0);
        $q = (int) ($k->kuota ?? 0);
        return $q > 0 && $t >= $q;
    })->count();
@endphp

{{-- Editorial Header (Ringkas, Tanpa Kotak Gradien Besar) --}}
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
    <div>
        <div class="small font-mono-num mb-1" style="color: var(--text-muted);">
            RINGKASAN AKADEMIK &bull; {{ now()->translatedFormat('d M Y') }}
        </div>
        <h2 class="fw-bold mb-1" style="letter-spacing: -0.025em; font-size: 1.65rem;">
            Halo, {{ auth()->user()->name }}
        </h2>
        <p class="mb-0 small" style="color: var(--text-secondary);">
            Okupansi kursi saat ini <strong class="font-mono-num" style="color: var(--text-primary);">{{ $totalTerisi }}/{{ $totalKursi }}</strong> ({{ $persenGlobal }}%) dari {{ $totalKelas }} kelas aktif.
        </p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="dropdown">
            <button class="btn btn-ghost-surface dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-lightning-charge me-1"></i> Aksi Cepat
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="background: var(--bg-surface); border-color: var(--border-hairline); border-radius: 12px;">
                <li><a class="dropdown-item small py-2" style="color: var(--text-primary);" href="{{ route('admin.mata-kuliah.create') }}"><i class="bi bi-book me-2 text-muted"></i>Tambah Mata Kuliah</a></li>
                <li><a class="dropdown-item small py-2" style="color: var(--text-primary);" href="{{ route('admin.dosen.create') }}"><i class="bi bi-person-badge me-2 text-muted"></i>Tambah Dosen</a></li>
                <li><a class="dropdown-item small py-2" style="color: var(--text-primary);" href="{{ route('admin.mahasiswa.create') }}"><i class="bi bi-person-plus me-2 text-muted"></i>Tambah Mahasiswa</a></li>
            </ul>
        </div>
        <a href="{{ route('admin.kelas.create') }}" class="btn btn-simak">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
        </a>
    </div>
</div>

{{-- 4 KPI Cards Ringkas & Modular --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.mata-kuliah.index') }}" class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="kpi-label">Mata Kuliah</span>
                <span class="kpi-icon-sm"><i class="bi bi-book"></i></span>
            </div>
            <div class="d-flex align-items-baseline justify-content-between">
                <span class="kpi-value font-mono-num">{{ $totalMk }}</span>
                <span class="small" style="color: var(--text-muted);">Kelola <i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.dosen.index') }}" class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="kpi-label">Dosen Pengampu</span>
                <span class="kpi-icon-sm"><i class="bi bi-person-badge"></i></span>
            </div>
            <div class="d-flex align-items-baseline justify-content-between">
                <span class="kpi-value font-mono-num">{{ $totalDosen }}</span>
                <span class="small" style="color: var(--text-muted);">Kelola <i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.mahasiswa.index') }}" class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="kpi-label">Mahasiswa</span>
                <span class="kpi-icon-sm"><i class="bi bi-people"></i></span>
            </div>
            <div class="d-flex align-items-baseline justify-content-between">
                <span class="kpi-value font-mono-num">{{ $totalMahasiswa }}</span>
                <span class="small" style="color: var(--text-muted);">Kelola <i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.kelas.index') }}" class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="kpi-label">Kelas Aktif</span>
                <span class="kpi-icon-sm"><i class="bi bi-layers"></i></span>
            </div>
            <div class="d-flex align-items-baseline justify-content-between gap-2">
                <div class="d-flex align-items-baseline gap-2">
                    <span class="kpi-value font-mono-num">{{ $totalKelas }}</span>
                    @if($kelasPenuhCount > 0)
                        <span class="badge bg-danger rounded-pill font-mono-num" style="font-size: 0.7rem;">{{ $kelasPenuhCount }} penuh</span>
                    @endif
                </div>
                <span class="small" style="color: var(--text-muted);">Detail <i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>
</div>

{{-- Panel Monitoring Kuota Fleksibel (Sliding Filter Tabs + Table/Grid Switcher) --}}
<div class="surface-panel overflow-hidden">
    <div class="p-3 p-md-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h5 class="fw-bold mb-0" style="font-size: 1.05rem;">Monitoring Kuota Kelas</h5>
            <small style="color: var(--text-muted);">Filter status atau ubah mode tampilan secara langsung</small>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            {{-- Sliding Segmented Filter --}}
            <div class="segmented-control" data-segmented id="statusFilterTabs">
                <div class="segmented-indicator"></div>
                <button type="button" class="segmented-btn active" data-filter="all">Semua</button>
                <button type="button" class="segmented-btn" data-filter="tersedia">Tersedia</button>
                <button type="button" class="segmented-btn" data-filter="hampir">Hampir Penuh</button>
                <button type="button" class="segmented-btn" data-filter="penuh">Penuh</button>
            </div>

            {{-- Search Input --}}
            <div class="input-group" style="width: 215px;">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" id="dashSearchInput" class="form-control form-control-sm" placeholder="Cari kelas / dosen...">
            </div>

            {{-- Sliding View Mode Toggle (Tabel vs Kartu) --}}
            <div class="segmented-control" data-segmented id="viewModeTabs">
                <div class="segmented-indicator"></div>
                <button type="button" class="segmented-btn active" data-view="table" title="Tampilan Tabel">
                    <i class="bi bi-list-ul"></i>
                </button>
                <button type="button" class="segmented-btn" data-view="grid" title="Tampilan Kartu">
                    <i class="bi bi-grid"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- MODE 1: TABLE VIEW --}}
    <div id="tableViewContainer" class="table-responsive">
        <table class="table table-hover table-modern">
            <thead>
                <tr>
                    <th>Mata Kuliah &amp; Kelas</th>
                    <th>Dosen Pengampu</th>
                    <th>Jadwal &amp; Ruang</th>
                    <th style="min-width: 210px;">Kuota</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarKelas as $kelas)
                    @php
                        $terisi = (int) ($kelas->terisi ?? 0);
                        $kuota = (int) ($kelas->kuota ?? 0);
                        $persen = $kuota > 0 ? min(100, round(($terisi / $kuota) * 100)) : 0;
                        $isPenuh = $kuota > 0 && $terisi >= $kuota;

                        if ($isPenuh) {
                            $barClass = 'bg-danger';
                            $badgeClass = 'bg-danger';
                            $statusText = 'Penuh';
                            $statusKey = 'penuh';
                        } elseif ($persen >= 70) {
                            $barClass = 'bg-warning';
                            $badgeClass = 'bg-warning-subtle';
                            $statusText = 'Hampir Penuh';
                            $statusKey = 'hampir';
                        } else {
                            $barClass = 'bg-success';
                            $badgeClass = 'bg-success-subtle';
                            $statusText = 'Tersedia';
                            $statusKey = 'tersedia';
                        }

                        $namaMk = $kelas->mataKuliah->nama ?? '-';
                        $kodeMk = $kelas->mataKuliah->kode ?? '';
                        $sks = $kelas->mataKuliah->sks ?? '-';
                        $namaDosen = $kelas->dosen->nama ?? '-';
                        $jamMulai = $kelas->jam_mulai ? substr($kelas->jam_mulai, 0, 5) : '-';
                        $jamSelesai = $kelas->jam_selesai ? substr($kelas->jam_selesai, 0, 5) : '-';
                        $searchStr = strtolower("$namaMk $kodeMk {$kelas->kode_kelas} $namaDosen {$kelas->hari} {$kelas->ruang}");
                    @endphp
                    <tr class="monitor-item" data-status="{{ $statusKey }}" data-search="{{ $searchStr }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold">{{ $namaMk }}</span>
                                <span class="badge bg-dark font-mono-num">{{ $kelas->kode_kelas }}</span>
                            </div>
                            <div class="small font-mono-num" style="color: var(--text-muted); font-size: 0.75rem;">
                                {{ $kodeMk }} &middot; {{ $sks }} SKS
                            </div>
                        </td>
                        <td class="small">{{ $namaDosen }}</td>
                        <td>
                            <div class="small fw-medium">{{ $kelas->hari }}</div>
                            <div class="font-mono-num" style="color: var(--text-muted); font-size: 0.75rem;">
                                {{ $jamMulai }}–{{ $jamSelesai }} &middot; {{ $kelas->ruang ?? '-' }}
                            </div>
                        </td>
                        <td>
                            <div class="d-flex justify-content-between font-mono-num mb-1" style="font-size: 0.76rem;">
                                <span>{{ $terisi }}/{{ $kuota }}</span>
                                <span style="color: var(--text-muted);">{{ $persen }}%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar progress-bar-dynamic {{ $barClass }}" data-width="{{ $persen }}"></div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $badgeClass }} rounded-pill px-2.5 py-1">{{ $statusText }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn btn-ghost-surface btn-sm row-quick-edit px-2.5">
                                <i class="bi bi-sliders me-1"></i>Atur
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color: var(--text-muted);">
                            Belum ada kelas yang dibuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODE 2: CARD GRID VIEW --}}
    <div id="gridViewContainer" class="p-3 p-md-4 d-none">
        <div class="row g-3">
            @forelse($daftarKelas as $kelas)
                @php
                    $terisi = (int) ($kelas->terisi ?? 0);
                    $kuota = (int) ($kelas->kuota ?? 0);
                    $persen = $kuota > 0 ? min(100, round(($terisi / $kuota) * 100)) : 0;
                    $isPenuh = $kuota > 0 && $terisi >= $kuota;

                    if ($isPenuh) {
                        $barClass = 'bg-danger';
                        $badgeClass = 'bg-danger';
                        $statusText = 'Penuh';
                        $statusKey = 'penuh';
                    } elseif ($persen >= 70) {
                        $barClass = 'bg-warning';
                        $badgeClass = 'bg-warning-subtle';
                        $statusText = 'Hampir Penuh';
                        $statusKey = 'hampir';
                    } else {
                        $barClass = 'bg-success';
                        $badgeClass = 'bg-success-subtle';
                        $statusText = 'Tersedia';
                        $statusKey = 'tersedia';
                    }

                    $namaMk = $kelas->mataKuliah->nama ?? '-';
                    $kodeMk = $kelas->mataKuliah->kode ?? '';
                    $sks = $kelas->mataKuliah->sks ?? '-';
                    $namaDosen = $kelas->dosen->nama ?? '-';
                    $jamMulai = $kelas->jam_mulai ? substr($kelas->jam_mulai, 0, 5) : '-';
                    $jamSelesai = $kelas->jam_selesai ? substr($kelas->jam_selesai, 0, 5) : '-';
                    $searchStr = strtolower("$namaMk $kodeMk {$kelas->kode_kelas} $namaDosen {$kelas->hari} {$kelas->ruang}");
                @endphp
                <div class="col-md-6 col-xl-4 monitor-item" data-status="{{ $statusKey }}" data-search="{{ $searchStr }}">
                    <div class="grid-kelas-card">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex gap-1">
                                <span class="badge bg-dark font-mono-num">{{ $kelas->kode_kelas }}</span>
                                <span class="badge bg-secondary-subtle font-mono-num">{{ $sks }} SKS</span>
                            </div>
                            <span class="badge {{ $badgeClass }} rounded-pill px-2.5 py-1">{{ $statusText }}</span>
                        </div>

                        <div class="fw-bold mb-1">{{ $namaMk }}</div>
                        <div class="small mb-3" style="color: var(--text-secondary);">
                            {{ $namaDosen }}
                        </div>

                        <div class="small font-mono-num mb-3 p-2 rounded-3" style="background: var(--bg-elevated); color: var(--text-secondary); font-size: 0.76rem;">
                            <i class="bi bi-clock me-1"></i>{{ $kelas->hari }}, {{ $jamMulai }}–{{ $jamSelesai }} &middot; {{ $kelas->ruang ?? '-' }}
                        </div>

                        <div class="mt-auto">
                            <div class="d-flex justify-content-between font-mono-num mb-1" style="font-size: 0.76rem;">
                                <span>{{ $terisi }}/{{ $kuota }} Kursi</span>
                                <span style="color: var(--text-muted);">{{ $persen }}%</span>
                            </div>
                            <div class="progress mb-3">
                                <div class="progress-bar progress-bar-dynamic {{ $barClass }}" data-width="{{ $persen }}"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="font-mono-num small" style="color: var(--text-muted);">{{ $kodeMk }}</span>
                                <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn btn-ghost-surface btn-sm px-3">
                                    <i class="bi bi-sliders me-1"></i>Edit Kuota
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4" style="color: var(--text-muted);">Belum ada data kelas.</div>
            @endforelse
        </div>
    </div>

    <div id="dashEmptyResult" class="text-center py-5 d-none" style="color: var(--text-muted);">
        <i class="bi bi-funnel fs-2 d-block mb-2"></i>
        <div class="small">Tidak ada kelas yang cocok dengan filter saat ini.</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        let currentStatus = 'all';
        const searchInput = document.getElementById('dashSearchInput');
        const emptyResult = document.getElementById('dashEmptyResult');
        const tableContainer = document.getElementById('tableViewContainer');
        const gridContainer = document.getElementById('gridViewContainer');

        function applyDashboardFilter() {
            const q = (searchInput?.value || '').toLowerCase().trim();
            const isGrid = !gridContainer.classList.contains('d-none');
            const activeScope = isGrid ? gridContainer : tableContainer;

            let visibleCount = 0;
            document.querySelectorAll('.monitor-item').forEach(el => {
                const matchStatus = currentStatus === 'all' || el.dataset.status === currentStatus;
                const matchSearch = !q || el.dataset.search.includes(q);
                const show = matchStatus && matchSearch;
                el.classList.toggle('d-none', !show);
                if (show && activeScope.contains(el)) visibleCount++;
            });

            if (emptyResult) {
                const hasAny = activeScope.querySelectorAll('.monitor-item').length > 0;
                emptyResult.classList.toggle('d-none', !hasAny || visibleCount > 0);
            }
        }

        document.querySelectorAll('#statusFilterTabs .segmented-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                currentStatus = btn.dataset.filter;
                applyDashboardFilter();
            });
        });

        document.querySelectorAll('#viewModeTabs .segmented-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.view;
                tableContainer.classList.toggle('d-none', mode !== 'table');
                gridContainer.classList.toggle('d-none', mode !== 'grid');
                applyDashboardFilter();
            });
        });

        searchInput?.addEventListener('input', applyDashboardFilter);

        // Inisialisasi lebar progress bar dari atribut data-width
        document.querySelectorAll('.progress-bar-dynamic').forEach(bar => {
            bar.style.width = (bar.dataset.width || 0) + '%';
        });
    })();
</script>
@endpush