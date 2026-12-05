<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermohonanKelas extends Model
{
    use HasFactory;

    protected $table = 'permohonan_kelas';

    protected $fillable = [
        'mahasiswa_id',
        'kelas_id',
        'alasan',
        'status',
        'catatan_admin',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}