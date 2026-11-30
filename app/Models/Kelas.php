<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;


class Kelas extends Model
{
    protected $table = 'kelas';
    protected $fillable = [
        'mata_kuliah_id', 'dosen_id', 'kode_kelas', 'hari',
        'jam_mulai', 'jam_selesai', 'ruang', 'kuota'
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }

    public function scopeWithTerisi(Builder $query)
    {
        return $query->withCount([
            'krs as terisi' => fn ($q) => $q->where('status', 'aktif')
        ]);
    }
}