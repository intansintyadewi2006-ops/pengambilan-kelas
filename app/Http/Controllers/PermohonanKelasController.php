<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\PermohonanKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermohonanKelasController extends Controller
{
    public function store(Request $request, Kelas $kelas)
    {
        $request->validate(['alasan' => 'required|string|min:10|max:500']);
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->firstOrFail();

        // Pastikan semua kelas paralel (A, B, C) untuk mata kuliah ini benar-benar penuh
        $semuaKelasMk = Kelas::where('mata_kuliah_id', $kelas->mata_kuliah_id)->get();
        foreach ($semuaKelasMk as $k) {
            $terisiKelas = Krs::where('kelas_id', $k->id)->where('status', 'aktif')->count();
            if ($terisiKelas < $k->kuota) {
                return back()->with('error', 'Kelas ' . $k->kode_kelas . ' masih tersedia, silakan ambil langsung.');
            }
        }

        // Cek apakah mahasiswa sudah mengambil mata kuliah ini
        $sudahAmbil = Krs::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'aktif')
            ->whereHas('kelas', fn ($q) => $q->where('mata_kuliah_id', $kelas->mata_kuliah_id))
            ->exists();
        if ($sudahAmbil) {
            return back()->with('error', 'Mata kuliah ini sudah Anda ambil.');
        }

        // Cek apakah sudah pernah mengajukan permohonan yang masih menunggu pada mata kuliah ini
        $sudahAjukan = PermohonanKelas::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'menunggu')
            ->whereHas('kelas', fn ($q) => $q->where('mata_kuliah_id', $kelas->mata_kuliah_id))
            ->exists();
        if ($sudahAjukan) {
            return back()->with('error', 'Permohonan Anda untuk mata kuliah ini masih menunggu persetujuan.');
        }

        PermohonanKelas::create([
            'mahasiswa_id' => $mahasiswa->id,
            'kelas_id'     => $kelas->id,
            'alasan'       => $request->alasan,
        ]);

        return back()->with('success', 'Semua kelas penuh. Permohonan terkirim, menunggu persetujuan admin.');
    }
}