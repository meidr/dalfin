<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    protected $table = 'nilai';
    
    protected $fillable = [
        'mahasiswa_id',
        'dosen_id',
        'jadwal_ujian_id',
        'jenis_penilai',
        'nilai_presentasi',
        'nilai_materi',
        'nilai_sikap',
        'nilai_total',
        'catatan',
    ];

    protected $casts = [
        'nilai_presentasi' => 'decimal:2',
        'nilai_materi' => 'decimal:2',
        'nilai_sikap' => 'decimal:2',
        'nilai_total' => 'decimal:2',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function jadwalUjian(): BelongsTo
    {
        return $this->belongsTo(JadwalUjian::class, 'jadwal_ujian_id');
    }

    public function calculateTotal(): float
    {
        // Bobot: Presentasi 30%, Materi 50%, Sikap 20%
        $total = ($this->nilai_presentasi * 0.3) + 
                 ($this->nilai_materi * 0.5) + 
                 ($this->nilai_sikap * 0.2);
        
        $this->nilai_total = round($total, 2);
        return $this->nilai_total;
    }

    public function getNilaiHurufAttribute(): string
    {
        $nilai = $this->nilai_total;
        
        return match(true) {
            $nilai >= 85 => 'A',
            $nilai >= 80 => 'A-',
            $nilai >= 75 => 'B+',
            $nilai >= 70 => 'B',
            $nilai >= 65 => 'B-',
            $nilai >= 60 => 'C+',
            $nilai >= 55 => 'C',
            $nilai >= 50 => 'D',
            default => 'E',
        };
    }
}
