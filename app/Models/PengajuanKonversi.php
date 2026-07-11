<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanKonversi extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_konversi';

    protected $fillable = [
        'kegiatan_mbkm_id',
        'mata_kuliah_id',
        'ai_similarity_score',
        'status_approval',
        'catatan_kaprodi',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'ai_similarity_score' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    // ── Relationships ─────────────────────────────────────

    public function kegiatanMbkm(): BelongsTo
    {
        return $this->belongsTo(KegiatanMbkm::class);
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function approvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ── Status Helpers ────────────────────────────────────

    public function isPending(): bool
    {
        return $this->status_approval === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status_approval === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status_approval === 'rejected';
    }
}
