<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BeritaAcara extends Model
{
    protected $table = 'berita_acara';
    
    protected $fillable = [
        'jadwal_ujian_id',
        'dosen_id',
        'file_path',
        'catatan_revisi',
        'rekomendasi',
    ];

    public function jadwalUjian(): BelongsTo
    {
        return $this->belongsTo(JadwalUjian::class, 'jadwal_ujian_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function getRekomendasiLabelAttribute(): string
    {
        return match($this->rekomendasi) {
            'lulus' => 'Lulus',
            'lulus_dengan_revisi' => 'Lulus dengan Revisi',
            'tidak_lulus' => 'Tidak Lulus',
            default => $this->rekomendasi,
        };
    }

    public function getRekomendasiBadgeAttribute(): string
    {
        return match($this->rekomendasi) {
            'lulus' => 'success',
            'lulus_dengan_revisi' => 'warning',
            'tidak_lulus' => 'danger',
            default => 'secondary',
        };
    }
}
