<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Mahasiswa;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KrsController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->firstOrFail();
        $krsAktif = Krs::with(['kelas.mataKuliah', 'kelas.dosen'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'aktif')
            ->get();

        return view('mahasiswa.krs.index', compact('krsAktif'));
    }

    public function store(int|string $kelasId)
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->firstOrFail();

        try {
            DB::transaction(function () use ($kelasId, $mahasiswa) {
                $kelas = Kelas::whereKey($kelasId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $sudahAktif = Krs::where('mahasiswa_id', $mahasiswa->id)
                    ->where('kelas_id', $kelas->id)
                    ->where('status', 'aktif')
                    ->exists();

                if ($sudahAktif) {
                    throw new Exception('Anda sudah mengambil kelas ini.');
                }

                $sudahAmbilMk = Krs::where('mahasiswa_id', $mahasiswa->id)
                    ->where('status', 'aktif')
                    ->whereHas('kelas', function ($q) use ($kelas) {
                        $q->where('mata_kuliah_id', $kelas->mata_kuliah_id);
                    })
                    ->exists();

                if ($sudahAmbilMk) {
                    throw new Exception('Anda sudah mengambil mata kuliah ini pada kelas lain.');
                }

                $bentrok = $mahasiswa->kelasAktif()
                    ->with('mataKuliah')
                    ->where('kelas.hari', $kelas->hari)
                    ->where('kelas.jam_mulai', '<', $kelas->jam_selesai)
                    ->where('kelas.jam_selesai', '>', $kelas->jam_mulai)
                    ->first();

                if ($bentrok) {
                    $namaMkBentrok = $bentrok->mataKuliah->nama ?? 'kelas lain';
                    $jamBentrok = substr($bentrok->jam_mulai, 0, 5) . '-' . substr($bentrok->jam_selesai, 0, 5);

                    throw new Exception("Jadwal bentrok dengan {$namaMkBentrok} ({$bentrok->hari} {$jamBentrok}).");
                }

                $terisi = Krs::where('kelas_id', $kelas->id)
                    ->where('status', 'aktif')
                    ->count();

                if ($terisi >= $kelas->kuota) {
                    throw new Exception('Kelas sudah penuh.');
                }

                Krs::updateOrCreate(
                    [
                        'mahasiswa_id' => $mahasiswa->id,
                        'kelas_id' => $kelas->id,
                    ],
                    [
                        'status' => 'aktif',
                        'tanggal_ambil' => now(),
                    ]
                );
            });

            return back()->with('success', 'Kelas berhasil diambil.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function batal(int|string $kelasId)
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->firstOrFail();

        $krs = Krs::where('mahasiswa_id', $mahasiswa->id)
            ->where('kelas_id', $kelasId)
            ->where('status', 'aktif')
            ->firstOrFail();

        $krs->update([
            'status' => 'batal',
        ]);

        return back()->with('success', 'Kelas berhasil dibatalkan dan kuota telah dikembalikan.');
    }
}