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
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }
    public function JadwalUjian(){
        return $this->belongsTo(JadwalUjian::class, 'jadwal_ujian_id');
    }
}
