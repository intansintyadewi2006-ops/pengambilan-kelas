@extends('layouts.app')

@section('title', 'Permohonan Kelas | SIMAK-NG')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Permohonan Kelas Penuh</h3>
        <p class="text-muted small mb-0">Dikelompokkan per mata kuliah untuk memudahkan keputusan tambah kursi atau buka kelas baru.</p>
    </div>
    <a href="{{ route('admin.kelas.create') }}" class="btn btn-simak btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Buka Kelas Baru
    </a>
</div>

@forelse($permohonan as $mkId => $items)
    @php $mk = $items->first()->kelas->mataKuliah; @endphp
    <div class="surface-panel mb-4 overflow-hidden">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-dark font-mono-num me-1">{{ $mk->kode ?? '-' }}</span>
                <strong>{{ $mk->nama ?? 'Mata Kuliah' }}</strong>
                <span class="text-muted small ms-2">({{ $items->where('status', 'menunggu')->count() }} menunggu)</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Kelas Tujuan</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $p)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $p->mahasiswa->user->name ?? '-' }}</div>
                                <div class="small text-muted">{{ $p->mahasiswa->nim ?? '-' }}</div>
                            </td>
                            <td>Kelas {{ $p->kelas->kode_kelas }} ({{ $p->kelas->hari }})</td>
                            <td class="small">
                                {{ $p->alasan }}
                                @if($p->catatan_admin)
                                    <div class="text-muted mt-1">Catatan: {{ $p->catatan_admin }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $p->status === 'menunggu' ? 'bg-warning-subtle' : ($p->status === 'disetujui' ? 'bg-success-subtle' : 'bg-danger-subtle') }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                @if($p->status === 'menunggu')
                                    <form method="POST" action="{{ route('admin.permohonan.setujui', $p->id) }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="catatan_admin" value="Disetujui admin (+1 kuota)">
                                        <button type="submit" class="btn btn-sm btn-simak">Setujui (+1 Kuota)</button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#tolak{{ $p->id }}">Tolak</button>

                                    <div class="modal fade text-start" id="tolak{{ $p->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('admin.permohonan.tolak', $p->id) }}" class="modal-content">
                                                @csrf
                                                <div class="modal-header">
                                                    <h6 class="modal-title fw-bold">Tolak Permohonan</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <label class="form-label small">Catatan Admin (Wajib)</label>
                                                    <textarea name="catatan_admin" class="form-control" rows="2" required></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Tolak</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted small">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="surface-panel p-5 text-center text-muted small">Belum ada permohonan kelas.</div>
@endforelse
@endsection