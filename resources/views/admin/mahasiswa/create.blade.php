@extends('layouts.app')

@section('title', 'Tambah Mahasiswa | SIMAK-NG UNUD')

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
                <i class="bi bi-person-plus-fill text-warning me-2"></i>Tambah Mahasiswa &amp; Akun Login
            </h5>
            <small class="text-white-50">Data profil akademik dan akun login SIMAK-NG akan dibuat secara otomatis.</small>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.mahasiswa.store') }}" method="POST" novalidate>
                @csrf

                <h6 class="fw-bold text-uppercase text-muted small mb-3">
                    <i class="bi bi-person-vcard text-danger me-1"></i> Data Akademik
                </h6>

                <div class="row g-3 mb-4">
                    <div class="col-md-5">
                        <label for="nim" class="form-label fw-semibold small">NIM <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nim"
                               name="nim"
                               value="{{ old('nim') }}"
                               maxlength="15"
                               class="form-control @error('nim') is-invalid @enderror"
                               placeholder="Misal: 2405541069"
                               required
                               autofocus>
                        @error('nim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-7">
                        <label for="nama" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               value="{{ old('nama') }}"
                               maxlength="100"
                               class="form-control @error('nama') is-invalid @enderror"
                               placeholder="Masukkan nama lengkap mahasiswa"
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
                               value="{{ old('prodi') }}"
                               maxlength="100"
                               class="form-control @error('prodi') is-invalid @enderror"
                               placeholder="Misal: Teknik Elektro"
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
                               value="{{ old('angkatan', date('Y')) }}"
                               min="2000"
                               max="2099"
                               class="form-control @error('angkatan') is-invalid @enderror"
                               placeholder="Misal: 2024"
                               required>
                        @error('angkatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="fw-bold text-uppercase text-muted small mb-3">
                    <i class="bi bi-shield-lock text-danger me-1"></i> Akun Login SIMAK-NG
                </h6>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold small">Email Login <span class="text-danger">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="Misal: mahasiswa@unud.ac.id"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold small">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   minlength="6"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 6 karakter"
                                   required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleMhsPwd" title="Tampilkan/Sembunyikan Password">
                                <i class="bi bi-eye" id="toggleMhsIcon"></i>
                            </button>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-outline-secondary rounded-3 px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-simak px-4">
                        <i class="bi bi-save me-1"></i> Simpan Mahasiswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const toggleBtn = document.getElementById('toggleMhsPwd');
    const pwdInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleMhsIcon');

    toggleBtn?.addEventListener('click', () => {
        const isPwd = pwdInput.type === 'password';
        pwdInput.type = isPwd ? 'text' : 'password';
        toggleIcon.className = isPwd ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
</script>
@endpush