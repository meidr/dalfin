<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanJudul extends Model
{
    protected $table = 'pengajuan_judul';
    
    protected $fillable = [
        'mahasiswa_id',
        'judul_1',
        'judul_2',
        'judul_3',
        'judul_terpilih',
        'status',
        'catatan',
        'disetujui_oleh',
        'tanggal_pengajuan',
        'tanggal_disetujui',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'tanggal_disetujui' => 'datetime',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'disetujui' => 'success',
            'ditolak' => 'danger',
            'revisi' => 'info',
            default => 'secondary',
        };
    }
}
