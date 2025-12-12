<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JadwalUjian extends Model
{
    protected $table = 'jadwal_ujian';
    
    protected $fillable = [
        'mahasiswa_id',
        'jenis',
        'tanggal_waktu',
        'ruang',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class, 'jadwal_ujian_id');
    }

    public function beritaAcara(): HasOne
    {
        return $this->hasOne(BeritaAcara::class, 'jadwal_ujian_id');
    }

    public function getJenisLabelAttribute(): string
    {
        return match($this->jenis) {
            'seminar_proposal' => 'Seminar Proposal',
            'sidang_skripsi' => 'Sidang Skripsi',
            'sidang_thesis' => 'Sidang Thesis',
            default => $this->jenis,
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'dijadwalkan' => 'primary',
            'selesai' => 'success',
            'ditunda' => 'warning',
            'dibatalkan' => 'danger',
            default => 'secondary',
        };
    }
}
