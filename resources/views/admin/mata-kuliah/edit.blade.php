@extends('layouts.app')

@section('title', 'Edit Mata Kuliah | SIMAK-NG UNUD')

@section('content')
<div class="container" style="max-width: 720px;">
    <div class="mb-3">
        <a href="{{ route('admin.mata-kuliah.index') }}" class="text-decoration-none text-muted small fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Mata Kuliah
        </a>
    </div>

    <div class="card card-modern overflow-hidden">
        <div class="card-header bg-dark text-white px-4 py-3 border-bottom border-danger border-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-pencil-square text-warning me-2"></i>Edit Mata Kuliah
            </h5>
            <small class="text-white-50">Perbarui informasi mata kuliah <strong>{{ $mataKuliah->kode }} - {{ $mataKuliah->nama }}</strong>.</small>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.mata-kuliah.update', $mataKuliah->id) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="kode" class="form-label fw-semibold small">Kode Mata Kuliah <span class="text-danger">*</span></label>
                        <input type="text"
                               id="kode"
                               name="kode"
                               value="{{ old('kode', $mataKuliah->kode) }}"
                               maxlength="10"
                               class="form-control @error('kode') is-invalid @enderror"
                               required>
                        @error('kode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="nama" class="form-label fw-semibold small">Nama Mata Kuliah <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               value="{{ old('nama', $mataKuliah->nama) }}"
                               maxlength="100"
                               class="form-control @error('nama') is-invalid @enderror"
                               required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="sks" class="form-label fw-semibold small">Jumlah SKS <span class="text-danger">*</span></label>
                        <select id="sks" name="sks" class="form-select @error('sks') is-invalid @enderror" required>
                            @for($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}" {{ old('sks', $mataKuliah->sks) == $i ? 'selected' : '' }}>{{ $i }} SKS</option>
                            @endfor
                        </select>
                        @error('sks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="semester" class="form-label fw-semibold small">Semester <span class="text-danger">*</span></label>
                        <select id="semester" name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                            @for($s = 1; $s <= 8; $s++)
                                <option value="{{ $s }}" {{ old('semester', $mataKuliah->semester) == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                            @endfor
                        </select>
                        @error('semester')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.mata-kuliah.index') }}" class="btn btn-outline-secondary rounded-3 px-4">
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