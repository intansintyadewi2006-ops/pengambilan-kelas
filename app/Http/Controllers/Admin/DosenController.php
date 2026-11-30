<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::latest()->get();
        return view('admin.dosen.index', compact('dosen'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nidn' => ['required', 'max:20', 'unique:dosen,nidn'],
            'nama' => ['required', 'max:100'],
        ]);

        Dosen::create($data);
        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $data = $request->validate([
            'nidn' => ['required', 'max:20', 'unique:dosen,nidn,' . $dosen->id],
            'nama' => ['required', 'max:100'],
        ]);

        $dosen->update($data);
        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        if ($dosen->kelas()->exists()) {
            return back()->with('error', 'Dosen tidak dapat dihapus karena masih mengampu kelas.');
        }
        $dosen->delete();
        return back()->with('success', 'Data dosen berhasil dihapus.');
    }
}