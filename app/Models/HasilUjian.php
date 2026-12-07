<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilUjian extends Model
{
    // Rayshard Bagian ini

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

    public function peserta(){
        return $this->belongsTo(Peserta::class);
    }
    public function JadwalUjian(){
        return $this->belongsTo(JadwalUjian::class);
    }
}
