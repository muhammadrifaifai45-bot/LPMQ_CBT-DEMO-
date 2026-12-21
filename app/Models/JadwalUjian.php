<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalUjian extends Model
{
   protected $fillable = [
       'judul_ujian',
       'tanggal_ujian',
       'waktu_mulai',
       'durasi',
       'kode_akses_expired_at',
       'is_active',
       'kode_akses',
       'jumlah_soal',
       'passing_grade',
    ];

   protected $casts = [
        'tanggal_ujian' => 'date',
        'kode_akses_expired_at' => 'datetime',
        'is_active' => 'boolean',
    ];

     public function hasilUjians(){
        return $this->hasMany(HasilUjian::class);
    }

    public function soalsTerpilih(){
        return $this->hasMany(Soal::class, 'used_in_jadwal_id');
    }

    public function soalEssayTerpilih(){
        return $this->hasMany(SoalEssay::class, 'used_in_jadwal_id')
        ->whereNull('peserta_id');
    }

    public function soals(){
        return $this->belongsToMany(Soal::class, 'jadwal_ujian_soal');
    }
}
