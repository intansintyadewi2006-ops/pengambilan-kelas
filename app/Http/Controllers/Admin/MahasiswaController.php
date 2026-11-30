<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::with('user')->latest()->get();
        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => ['required', 'max:15', 'unique:mahasiswa,nim'],
            'nama' => ['required', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'prodi' => ['required', 'max:100'],
            'angkatan' => ['required', 'digits:4', 'integer'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $data['nim'],
                'nama' => $data['nama'],
                'prodi' => $data['prodi'],
                'angkatan' => $data['angkatan'],
            ]);
        });

        return redirect()->route('admin.mahasiswa.index')->with('success', 'Mahasiswa dan akun login berhasil dibuat.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'nim' => ['required', 'max:15', 'unique:mahasiswa,nim,' . $mahasiswa->id],
            'nama' => ['required', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email,' . $mahasiswa->user_id],
            'prodi' => ['required', 'max:100'],
            'angkatan' => ['required', 'digits:4', 'integer'],
        ]);

        DB::transaction(function () use ($data, $mahasiswa) {
            $mahasiswa->user->update([
                'name' => $data['nama'],
                'email' => $data['email'],
            ]);

            $mahasiswa->update([
                'nim' => $data['nim'],
                'nama' => $data['nama'],
                'prodi' => $data['prodi'],
                'angkatan' => $data['angkatan'],
            ]);
        });

        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->user->delete(); // Otomatis menghapus mahasiswa via cascadeOnDelete
        return back()->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}