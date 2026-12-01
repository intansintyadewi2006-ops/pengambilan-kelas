@extends('layouts.app')

@section('title', 'Tambah Kelas | SIMAK-NG UNUD')

@section('content')
@php
    $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
@endphp

<div class="container" style="max-width: 820px;">
    <div class="mb-3">
        <a href="{{ route('admin.kelas.index') }}" class="text-decoration-none text-muted small fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kelas
        </a>
    </div>

    <div class="card card-modern overflow-hidden">
        <div class="card-header bg-dark text-white px-4 py-3 border-bottom border-danger border-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-plus-circle-fill text-warning me-2"></i>Tambah Kelas Baru
            </h5>
            <small class="text-white-50">Tentukan mata kuliah, dosen pengampu, jadwal perkuliahan, ruang, dan batas kuota kelas.</small>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.kelas.store') }}" method="POST" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="mata_kuliah_id" class="form-label fw-semibold small">Mata Kuliah <span class="text-danger">*</span></label>
                        <select id="mata_kuliah_id" name="mata_kuliah_id" class="form-select @error('mata_kuliah_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Mata Kuliah --</option>
                            @foreach($mataKuliah as $mk)
                                <option value="{{ $mk->id }}" {{ old('mata_kuliah_id') == $mk->id ? 'selected' : '' }}>
                                    [{{ $mk->kode }}] {{ $mk->nama }} ({{ $mk->sks }} SKS)
                                </option>
                            @endforeach
                        </select>
                        @error('mata_kuliah_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="kode_kelas" class="form-label fw-semibold small">Kode Kelas <span class="text-danger">*</span></label>
                        <input type="text"
                               id="kode_kelas"
                               name="kode_kelas"
                               value="{{ old('kode_kelas') }}"
                               maxlength="5"
                               class="form-control @error('kode_kelas') is-invalid @enderror"
                               placeholder="Misal: A, B, atau C"
                               required>
                        @error('kode_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Maksimal 5 karakter (unik per mata kuliah).</div>
                    </div>

                    <div class="col-12">
                        <label for="dosen_id" class="form-label fw-semibold small">Dosen Pengampu <span class="text-danger">*</span></label>
                        <select id="dosen_id" name="dosen_id" class="form-select @error('dosen_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Dosen Pengampu --</option>
                            @foreach($dosen as $d)
                                <option value="{{ $d->id }}" {{ old('dosen_id') == $d->id ? 'selected' : '' }}>
                                    {{ $d->nama }} (NIDN: {{ $d->nidn }})
                                </option>
                            @endforeach
                        </select>
                        @error('dosen_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="hari" class="form-label fw-semibold small">Hari <span class="text-danger">*</span></label>
                        <select id="hari" name="hari" class="form-select @error('hari') is-invalid @enderror" required>
                            <option value="">-- Pilih Hari --</option>
                            @foreach($daftarHari as $hari)
                                <option value="{{ $hari }}" {{ old('hari') == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                            @endforeach
                        </select>
                        @error('hari')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="jam_mulai" class="form-label fw-semibold small">Jam Mulai <span class="text-danger">*</span></label>
                        <input type="time"
                               id="jam_mulai"
                               name="jam_mulai"
                               value="{{ old('jam_mulai') }}"
                               class="form-control @error('jam_mulai') is-invalid @enderror"
                               required>
                        @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="jam_selesai" class="form-label fw-semibold small">Jam Selesai <span class="text-danger">*</span></label>
                        <input type="time"
                               id="jam_selesai"
                               name="jam_selesai"
                               value="{{ old('jam_selesai') }}"
                               class="form-control @error('jam_selesai') is-invalid @enderror"
                               required>
                        @error('jam_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-7">
                        <label for="ruang" class="form-label fw-semibold small">Ruang Kelas <span class="text-danger">*</span></label>
                        <input type="text"
                               id="ruang"
                               name="ruang"
                               value="{{ old('ruang') }}"
                               maxlength="30"
                               class="form-control @error('ruang') is-invalid @enderror"
                               placeholder="Misal: Lab Komputer 1 / R.302"
                               required>
                        @error('ruang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="kuota" class="form-label fw-semibold small">Kuota Maksimal (Kursi) <span class="text-danger">*</span></label>
                        <input type="number"
                               id="kuota"
                               name="kuota"
                               value="{{ old('kuota', 30) }}"
                               min="1"
                               class="form-control @error('kuota') is-invalid @enderror"
                               placeholder="Minimal 1"
                               required>
                        @error('kuota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Gunakan kuota kecil (misal 1–2) jika ingin membuat kelas simulasi demo.</div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary rounded-3 px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-simak px-4">
                        <i class="bi bi-save me-1"></i> Simpan Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection