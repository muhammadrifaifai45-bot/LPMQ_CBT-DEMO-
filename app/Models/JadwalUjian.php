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
       'is_active',
       'kategori_soal',
       'kode_akses',
       'jumlah_soal',
       'passing_grade',
    ];

    protected $casts = [
        'tanggal_ujian' => 'date',
        'is_active' => 'boolean',
   ];
}
