<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['mataKuliah', 'dosen'])->withTerisi()->latest()->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $mataKuliah = MataKuliah::all();
        $dosen = Dosen::all();
        return view('admin.kelas.create', compact('mataKuliah', 'dosen'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'dosen_id' => ['required', 'exists:dosen,id'],
            'kode_kelas' => ['required', 'max:5'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
            'ruang' => ['required', 'max:30'],
            'kuota' => ['required', 'integer', 'min:1'],
        ]);

        $duplikat = Kelas::where('mata_kuliah_id', $data['mata_kuliah_id'])
            ->where('kode_kelas', $data['kode_kelas'])
            ->exists();

        if ($duplikat) {
            return back()->withErrors(['kode_kelas' => 'Kode kelas sudah ada untuk mata kuliah ini.'])->withInput();
        }

        Kelas::create($data);
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dibuat.');
    }

    public function edit(Kelas $kela)
    {
        $kelas = $kela;
        $mataKuliah = MataKuliah::all();
        $dosen = Dosen::all();
        return view('admin.kelas.edit', compact('kelas', 'mataKuliah', 'dosen'));
    }

    public function update(Request $request, Kelas $kela)
    {
        $kelas = $kela;
        $data = $request->validate([
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'dosen_id' => ['required', 'exists:dosen,id'],
            'kode_kelas' => ['required', 'max:5'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
            'ruang' => ['required', 'max:30'],
            'kuota' => ['required', 'integer', 'min:1'],
        ]);

        // Validasi kuota minimal sebesar peserta aktif
        $terisi = $kelas->krs()->where('status', 'aktif')->count();
        if ($data['kuota'] < $terisi) {
            return back()->withErrors([
                'kuota' => "Kuota tidak boleh lebih kecil dari peserta aktif ($terisi)."
            ])->withInput();
        }

        $kelas->update($data);
        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        $kelas = $kela;
        if ($kelas->krs()->where('status', 'aktif')->exists()) {
            return back()->with('error', 'Kelas tidak dapat dihapus karena masih memiliki peserta aktif.');
        }

        try {
            $kelas->delete();
            return back()->with('success', 'Kelas berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Kelas tidak dapat dihapus karena terikat riwayat transaksi KRS.');
        }
    }
}