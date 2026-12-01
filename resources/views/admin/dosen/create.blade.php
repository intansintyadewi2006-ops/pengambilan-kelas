@extends('layouts.app')

@section('title', 'Tambah Dosen | SIMAK-NG UNUD')

@section('content')
<div class="container" style="max-width: 720px;">
    <div class="mb-3">
        <a href="{{ route('admin.dosen.index') }}" class="text-decoration-none text-muted small fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Dosen
        </a>
    </div>

    <div class="card card-modern overflow-hidden">
        <div class="card-header bg-dark text-white px-4 py-3 border-bottom border-danger border-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-plus-circle-fill text-warning me-2"></i>Tambah Data Dosen Baru
            </h5>
            <small class="text-white-50">Masukkan NIDN dan nama lengkap beserta gelar akademik dosen.</small>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.dosen.store') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="nidn" class="form-label fw-semibold small">NIDN <span class="text-danger">*</span></label>
                    <input type="text"
                           id="nidn"
                           name="nidn"
                           value="{{ old('nidn') }}"
                           maxlength="20"
                           class="form-control @error('nidn') is-invalid @enderror"
                           placeholder="Misal: 0012058501"
                           required
                           autofocus>
                    @error('nidn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Maksimal 20 karakter dan harus unik.</div>
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold small">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           value="{{ old('nama') }}"
                           maxlength="100"
                           class="form-control @error('nama') is-invalid @enderror"
                           placeholder="Misal: Dr. Ir. I Made Sudarma, M.T."
                           required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.dosen.index') }}" class="btn btn-outline-secondary rounded-3 px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-simak px-4">
                        <i class="bi bi-save me-1"></i> Simpan Dosen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection