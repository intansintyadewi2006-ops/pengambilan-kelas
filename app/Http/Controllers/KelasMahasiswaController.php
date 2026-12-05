<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;

class KelasMahasiswaController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['mataKuliah', 'dosen'])
            ->withTerisi()
            ->get();

        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        
        $jadwalSaya = $mahasiswa
            ? Kelas::with('mataKuliah')
                ->whereIn(
                    'id',
                    Krs::where('mahasiswa_id', $mahasiswa->id)
                        ->where('status', 'aktif')
                        ->pluck('kelas_id')
                )
                ->get()
            : collect();

        foreach ($kelas as $k) {
            $k->bentrokDengan = $jadwalSaya->first(
                fn ($j) => $j->id !== $k->id
                    && $j->hari === $k->hari
                    && $j->jam_mulai < $k->jam_selesai
                    && $j->jam_selesai > $k->jam_mulai
            );
        }

        return view('mahasiswa.kelas.index', compact('kelas'));
    }
}