<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\PermohonanKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PermohonanController extends Controller
{
    public function index()
    {
        $permohonan = PermohonanKelas::with(['mahasiswa.user', 'kelas.mataKuliah'])
            ->latest()
            ->get()
            ->groupBy(fn ($p) => $p->kelas->mata_kuliah_id);

        return view('admin.permohonan.index', compact('permohonan'));
    }

    public function setujui(Request $request, PermohonanKelas $permohonan)
    {
        try {
            DB::transaction(function () use ($permohonan, $request) {
                $p = PermohonanKelas::lockForUpdate()->findOrFail($permohonan->id);
                if ($p->status !== 'menunggu') {
                    throw ValidationException::withMessages(['status' => 'Permohonan sudah diproses.']);
                }

                $kelas = Kelas::lockForUpdate()->findOrFail($p->kelas_id);
                $mahasiswa = $p->mahasiswa;

                // Cek duplikat mata kuliah
                $sudah = Krs::where('mahasiswa_id', $mahasiswa->id)->where('status', 'aktif')
                    ->whereHas('kelas', fn ($q) => $q->where('mata_kuliah_id', $kelas->mata_kuliah_id))
                    ->exists();
                if ($sudah) {
                    throw ValidationException::withMessages(['status' => 'Mahasiswa sudah mengambil mata kuliah ini.']);
                }

                // Cek bentrok jadwal
                $bentrok = $mahasiswa->kelasAktif()
                    ->where('kelas.hari', $kelas->hari)
                    ->where('kelas.jam_mulai', '<', $kelas->jam_selesai)
                    ->where('kelas.jam_selesai', '>', $kelas->jam_mulai)
                    ->exists();
                if ($bentrok) {
                    throw ValidationException::withMessages(['status' => 'Jadwal bentrok dengan kelas lain mahasiswa.']);
                }

                // Naikkan kuota +1 jika memang penuh
                $terisi = Krs::where('kelas_id', $kelas->id)->where('status', 'aktif')->count();
                if ($terisi >= $kelas->kuota) {
                    $kelas->increment('kuota');
                }

                Krs::updateOrCreate(
                    ['mahasiswa_id' => $mahasiswa->id, 'kelas_id' => $kelas->id],
                    ['status' => 'aktif', 'tanggal_ambil' => now()]
                );

                $p->update(['status' => 'disetujui', 'catatan_admin' => $request->catatan_admin]);
            });
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        return back()->with('success', 'Permohonan disetujui, mahasiswa masuk ke kelas.');
    }

    public function tolak(Request $request, PermohonanKelas $permohonan)
    {
        $request->validate(['catatan_admin' => 'required|string|max:500']);
        abort_if($permohonan->status !== 'menunggu', 422);
        $permohonan->update(['status' => 'ditolak', 'catatan_admin' => $request->catatan_admin]);
        return back()->with('success', 'Permohonan ditolak.');
    }
}