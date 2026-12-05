<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Mahasiswa extends Model
{
    /** @use HasFactory<\Database\Factories\MahasiswaFactory> */
    use HasFactory;
    protected $table = 'mahasiswa';

    protected $fillable = ['user_id', 'nim', 'nama', 'prodi', 'angkatan'];

    public function user(): BelongsTo
    {
    return $this->belongsTo(User::class);
    }

    public function kelasAktif()
    {
        return $this->belongsToMany(Kelas::class, 'krs', 'mahasiswa_id', 'kelas_id')
            ->wherePivot('status', 'aktif')
            ->withPivot(['status', 'tanggal_ambil'])
            ->withTimestamps();
    }
}

