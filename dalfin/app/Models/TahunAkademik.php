<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAkademik extends Model
{
    protected $table = 'tahun_akademik';
    
    protected $fillable = [
        'tahun',
        'semester',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public static function getAktif()
    {
        return self::where('aktif', true)->first();
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }
}
