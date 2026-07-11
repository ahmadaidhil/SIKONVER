<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KegiatanMbkm extends Model
{
    use HasFactory;

    protected $table = 'kegiatan_mbkm';

    protected $fillable = [
        'user_id',
        'nama_program',
        'nama_mitra',
        'posisi',
        'jumlah_sks',
        'deskripsi_kegiatan',
        'file_path',
        'status',
    ];

    // ── Relationships ─────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pengajuanKonversi(): HasMany
    {
        return $this->hasMany(PengajuanKonversi::class);
    }

    // ── Status Helpers ────────────────────────────────────

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isSubmitted(): bool
    {
        return $this->status === 'submitted';
    }
}
