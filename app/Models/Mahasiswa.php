<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $fillable = ['user_id', 'nim', 'nama', 'prodi', 'angkatan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }

    public function kelasAktif()
    {
        return $this->belongsToMany(Kelas::class, 'krs')
            ->wherePivot('status', 'aktif')
            ->withPivot('status', 'tanggal_ambil');
    }
}