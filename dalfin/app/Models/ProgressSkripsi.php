<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressSkripsi extends Model
{
    protected $table = 'progress_skripsi';
    
    protected $fillable = [
        'mahasiswa_id',
        'status',
        'persentase',
        'status_kelulusan',
        'nilai_huruf',
        'ipk',
        'tanggal_lulus',
    ];

    protected $casts = [
        'tanggal_lulus' => 'date',
        'ipk' => 'decimal:2',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pengajuan_judul' => 'Pengajuan Judul',
            'judul_disetujui' => 'Judul Disetujui',
            'pembimbing_ditentukan' => 'Pembimbing Ditentukan',
            'proposal_upload' => 'Upload Proposal',
            'seminar_proposal' => 'Seminar Proposal',
            'bab_1_3' => 'BAB I - III',
            'bab_4_5' => 'BAB IV - V',
            'draft_lengkap' => 'Draft Lengkap',
            'layak_ujian' => 'Layak Ujian',
            'sidang' => 'Sidang',
            'revisi_pasca_sidang' => 'Revisi Pasca Sidang',
            'lulus' => 'Lulus',
            default => $this->status,
        };
    }

    public function updatePersentase(): void
    {
        $persentase = match($this->status) {
            'pengajuan_judul' => 5,
            'judul_disetujui' => 10,
            'pembimbing_ditentukan' => 15,
            'proposal_upload' => 25,
            'seminar_proposal' => 35,
            'bab_1_3' => 50,
            'bab_4_5' => 65,
            'draft_lengkap' => 75,
            'layak_ujian' => 80,
            'sidang' => 90,
            'revisi_pasca_sidang' => 95,
            'lulus' => 100,
            default => 0,
        };

        $this->persentase = $persentase;
        $this->save();
    }

    public function getStatusKelulusanBadgeAttribute(): string
    {
        return match($this->status_kelulusan) {
            'lulus' => 'success',
            'tidak_lulus' => 'danger',
            default => 'secondary',
        };
    }
}
