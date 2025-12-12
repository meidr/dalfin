<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokumen extends Model
{
    protected $table = 'dokumen';
    
    protected $fillable = [
        'mahasiswa_id',
        'tipe',
        'nama_file',
        'path',
        'status',
        'catatan',
        'direview_oleh',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'direview_oleh');
    }

    public function getTipeLabelAttribute(): string
    {
        return match($this->tipe) {
            'proposal' => 'Proposal',
            'bab1' => 'BAB I',
            'bab2' => 'BAB II',
            'bab3' => 'BAB III',
            'bab4' => 'BAB IV',
            'bab5' => 'BAB V',
            'draft_lengkap' => 'Draft Lengkap',
            'revisi' => 'Revisi',
            'naskah_final' => 'Naskah Final',
            default => $this->tipe,
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'disetujui' => 'success',
            'revisi' => 'info',
            default => 'secondary',
        };
    }
}
