<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalMk = MataKuliah::count();
        $totalDosen = Dosen::count();
        $totalMahasiswa = Mahasiswa::count();
        $totalKelas = Kelas::count();
        $daftarKelas = Kelas::with(['mataKuliah', 'dosen'])->withTerisi()->get();

        return view('admin.dashboard', compact(
            'totalMk', 'totalDosen', 'totalMahasiswa', 'totalKelas', 'daftarKelas'
        ));
    }

    public function mahasiswa()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->firstOrFail();
        $kelasAktif = $mahasiswa->kelasAktif()->with('mataKuliah')->get();
        $jumlahKelas = $kelasAktif->count();
        $totalSks = $kelasAktif->sum(fn ($k) => $k->mataKuliah->sks);

        return view('mahasiswa.dashboard', compact('mahasiswa', 'jumlahKelas', 'totalSks', 'kelasAktif'));
    }
}