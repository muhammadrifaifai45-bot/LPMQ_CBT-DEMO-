<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HasilUjian extends Model
{
    protected $table = 'hasil_ujians';

    protected $fillable = [
        'jadwal_ujian_id',
        'peserta_id',
        'waktu_mulai',
        'waktu_selesai',
        'jumlah_benar',
        'jumlah_salah',
        'nilai',
        'status_seleksi',
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }

    public function jadwalUjian()
    {
        return $this->belongsTo(JadwalUjian::class, 'jadwal_ujian_id');
    }

    public function soalEssays(): HasMany
    {
        return $this->hasMany(SoalEssay::class, 'peserta_id', 'peserta_id');
    }
}