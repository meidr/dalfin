<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nim_nip',
        'prodi_id',
        'no_hp',
        'alamat',
        'foto',
        'profile_update_count',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    public function pengajuanJudul(): HasMany
    {
        return $this->hasMany(PengajuanJudul::class, 'mahasiswa_id');
    }

    public function pembimbingPenguji(): HasOne
    {
        return $this->hasOne(PembimbingPenguji::class, 'mahasiswa_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(Dokumen::class, 'mahasiswa_id');
    }

    public function bimbinganSebagaiMahasiswa(): HasMany
    {
        return $this->hasMany(Bimbingan::class, 'mahasiswa_id');
    }

    public function bimbinganSebagaiDosen(): HasMany
    {
        return $this->hasMany(Bimbingan::class, 'dosen_id');
    }

    public function jadwalUjian(): HasMany
    {
        return $this->hasMany(JadwalUjian::class, 'mahasiswa_id');
    }

    public function nilaiSebagaiMahasiswa(): HasMany
    {
        return $this->hasMany(Nilai::class, 'mahasiswa_id');
    }

    public function nilaiSebagaiDosen(): HasMany
    {
        return $this->hasMany(Nilai::class, 'dosen_id');
    }

    public function progressSkripsi(): HasOne
    {
        return $this->hasOne(ProgressSkripsi::class, 'mahasiswa_id');
    }

    // Role Helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDosen(): bool
    {
        return $this->role === 'dosen';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    // Get mahasiswa yang dibimbing (untuk dosen)
    public function mahasiswaBimbingan(): HasMany
    {
        return $this->hasMany(PembimbingPenguji::class, 'pembimbing1_id')
            ->orWhere('pembimbing2_id', $this->id);
    }

    // Get mahasiswa yang diuji (untuk dosen)
    public function mahasiswaUji(): HasMany
    {
        return $this->hasMany(PembimbingPenguji::class, 'penguji1_id')
            ->orWhere('penguji2_id', $this->id);
    }

    // Scope untuk filter by role
    public function scopeMahasiswa($query)
    {
        return $query->where('role', 'mahasiswa');
    }

    public function scopeDosen($query)
    {
        return $query->where('role', 'dosen');
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }
}
