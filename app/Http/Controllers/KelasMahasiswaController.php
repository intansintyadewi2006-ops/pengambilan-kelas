<?php

namespace App\Http\Controllers;

use App\Models\Kelas;

class KelasMahasiswaController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['mataKuliah', 'dosen'])
            ->withTerisi()
            ->get();

        return view('mahasiswa.kelas.index', compact('kelas'));
    }
}