<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bimbingan extends Model
{
    protected $table = 'bimbingan';
    
    protected $fillable = [
        'mahasiswa_id',
        'dosen_id',
        'tanggal',
        'jam',
        'catatan_mahasiswa',
        'catatan_dosen',
        'status',
        'pertemuan_ke',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'dijadwalkan' => 'primary',
            'selesai' => 'success',
            'dibatalkan' => 'danger',
            default => 'secondary',
        };
    }
}
