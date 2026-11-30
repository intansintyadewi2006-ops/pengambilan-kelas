<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index()
    {
        $mataKuliah = MataKuliah::latest()->get();
        return view('admin.mata-kuliah.index', compact('mataKuliah'));
    }

    public function create()
    {
        return view('admin.mata-kuliah.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'max:10', 'unique:mata_kuliah,kode'],
            'nama' => ['required', 'max:100'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
        ]);

        MataKuliah::create($data);
        return redirect()->route('admin.mata-kuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $mataKuliah)
    {
        return view('admin.mata-kuliah.edit', compact('mataKuliah'));
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $data = $request->validate([
            'kode' => ['required', 'max:10', 'unique:mata_kuliah,kode,' . $mataKuliah->id],
            'nama' => ['required', 'max:100'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
        ]);

        $mataKuliah->update($data);
        return redirect()->route('admin.mata-kuliah.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        if ($mataKuliah->kelas()->exists()) {
            return back()->with('error', 'Mata kuliah tidak dapat dihapus karena sudah memiliki kelas.');
        }
        $mataKuliah->delete();
        return back()->with('success', 'Mata kuliah berhasil dihapus.');
    }
}