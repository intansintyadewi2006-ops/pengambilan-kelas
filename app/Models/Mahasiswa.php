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

    public function user(): BelongsTo
    {
    return $this->belongsTo(User::class);
    }

    public function kelasAktif(): BelongsToMany
    {
    return $this->belongsToMany(Kelas::class, 'krs', 'mahasiswa_id', 'kelas_id');
    }
}

