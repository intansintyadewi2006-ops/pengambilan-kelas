<?php

use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelasMahasiswaController;
use App\Http\Controllers\KrsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PermohonanController as AdminPermohonanController;
use App\Http\Controllers\PermohonanKelasController;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::user()->role === 'mahasiswa') {
            return redirect()->route('mahasiswa.dashboard');
        }
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('mata-kuliah', MataKuliahController::class);
        Route::resource('dosen', DosenController::class);
        Route::resource('mahasiswa', MahasiswaController::class);
        Route::resource('kelas', KelasController::class);
        Route::get('/permohonan', [AdminPermohonanController::class, 'index'])->name('permohonan.index');
        Route::post('/permohonan/{permohonan}/setujui', [AdminPermohonanController::class, 'setujui'])->name('permohonan.setujui');
        Route::post('/permohonan/{permohonan}/tolak', [AdminPermohonanController::class, 'tolak'])->name('permohonan.tolak');
    });

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])->name('dashboard');
        Route::get('/kelas', [KelasMahasiswaController::class, 'index'])->name('kelas.index');
        Route::post('/kelas/{kelas}/ambil', [KrsController::class, 'store'])->name('kelas.ambil');
        Route::get('/kelas-saya', [KrsController::class, 'index'])->name('krs.index');
        Route::post('/kelas/{kelas}/batal', [KrsController::class, 'batal'])->name('kelas.batal');
        Route::post('/kelas/{kelas}/permohonan', [PermohonanKelasController::class, 'store'])->name('permohonan.store');
    });