<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliah';

    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks',
        'program_studi',
        'deskripsi_cpmk',
        'file_rps',
    ];

    // ── Relationships ─────────────────────────────────────

    public function pengajuanKonversi(): HasMany
    {
        return $this->hasMany(PengajuanKonversi::class);
    }
}
