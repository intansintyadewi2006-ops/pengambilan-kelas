<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\PermohonanKelas;
use Illuminate\Support\Facades\Auth;

class KelasMahasiswaController extends Controller
{
    public function index()
    {
        // urut per mata kuliah lalu kode kelas, supaya A selalu sebelum B
        $kelas = Kelas::with(['mataKuliah', 'dosen'])
            ->withTerisi()
            ->orderBy('mata_kuliah_id')
            ->orderBy('kode_kelas')
            ->get();

        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();

        $krsAktif = $mahasiswa
            ? Krs::where('mahasiswa_id', $mahasiswa->id)
                ->where('status', 'aktif')
                ->pluck('kelas_id')
                ->all()
            : [];

        $ajukanIds = $mahasiswa
            ? PermohonanKelas::where('mahasiswa_id', $mahasiswa->id)
                ->where('status', 'menunggu')
                ->pluck('kelas_id')
                ->all()
            : [];

        $jadwalSaya = Kelas::with('mataKuliah')
            ->whereIn('id', $krsAktif)
            ->get();

        // Proses per mata kuliah. Objek $k yang diubah di sini sama dengan yang ada di $kelas.
        foreach ($kelas->groupBy('mata_kuliah_id') as $grup) {
            $semuaPenuh = $grup->every(fn ($k) => $k->terisi >= $k->kuota);
            $mkSudahDiambil = $grup->contains(fn ($k) => in_array($k->id, $krsAktif));
            $adaPenuh = false;

            foreach ($grup as $k) {
                $k->penuh = $k->terisi >= $k->kuota;
                $k->sudahDiambil = in_array($k->id, $krsAktif);
                $k->sudahAjukan = in_array($k->id, $ajukanIds);
                $k->mkSudahDiambil = $mkSudahDiambil;
                $k->semuaPenuh = $semuaPenuh;

                // rekomendasi: kelas yang masih ada kursi, setelah ada kelas sebelumnya yang penuh
                $k->rekomendasi = ! $mkSudahDiambil && $adaPenuh && ! $k->penuh;

                $k->bentrokDengan = $jadwalSaya->first(
                    fn ($j) => $j->id !== $k->id
                        && $j->hari === $k->hari
                        && $j->jam_mulai < $k->jam_selesai
                        && $j->jam_selesai > $k->jam_mulai
                );

                if ($k->penuh) {
                    $adaPenuh = true;
                }
            }
        }

        return view('mahasiswa.kelas.index', compact('kelas'));
    }
}