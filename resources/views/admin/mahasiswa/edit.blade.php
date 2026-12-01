@extends('layouts.app')

@section('title', 'Edit Mahasiswa | SIMAK-NG UNUD')

@section('content')
<div class="container" style="max-width: 780px;">
    <div class="mb-3">
        <a href="{{ route('admin.mahasiswa.index') }}" class="text-decoration-none text-muted small fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Mahasiswa
        </a>
    </div>

    <div class="card card-modern overflow-hidden">
        <div class="card-header bg-dark text-white px-4 py-3 border-bottom border-danger border-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Mahasiswa
            </h5>
            <small class="text-white-50">Perbarui data profil dan email login untuk <strong>{{ $mahasiswa->nama }} ({{ $mahasiswa->nim }})</strong>.</small>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.mahasiswa.update', $mahasiswa->id) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="nim" class="form-label fw-semibold small">NIM <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nim"
                               name="nim"
                               value="{{ old('nim', $mahasiswa->nim) }}"
                               maxlength="15"
                               class="form-control @error('nim') is-invalid @enderror"
                               required>
                        @error('nim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-7">
                        <label for="nama" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               value="{{ old('nama', $mahasiswa->nama) }}"
                               maxlength="100"
                               class="form-control @error('nama') is-invalid @enderror"
                               required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="prodi" class="form-label fw-semibold small">Program Studi <span class="text-danger">*</span></label>
                        <input type="text"
                               id="prodi"
                               name="prodi"
                               value="{{ old('prodi', $mahasiswa->prodi) }}"
                               maxlength="100"
                               class="form-control @error('prodi') is-invalid @enderror"
                               required>
                        @error('prodi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="angkatan" class="form-label fw-semibold small">Angkatan <span class="text-danger">*</span></label>
                        <input type="number"
                               id="angkatan"
                               name="angkatan"
                               value="{{ old('angkatan', $mahasiswa->angkatan) }}"
                               min="2000"
                               max="2099"
                               class="form-control @error('angkatan') is-invalid @enderror"
                               required>
                        @error('angkatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label fw-semibold small">Email Login <span class="text-danger">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $mahasiswa->user->email ?? '') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-outline-secondary rounded-3 px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-simak px-4">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection