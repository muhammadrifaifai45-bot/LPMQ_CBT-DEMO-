<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $table = 'soals';

    protected $fillable = [
        'kategori',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'tipe',
        'kategori_id',
        'tingkat_kesulitan',
        'batch_import',
        'used_in_jadwal_id',
        'gambar',
        'deskripsi_gambar',
        'kunci_jawaban',
    ];


    public function jadwalUjians(){
        return $this->belongsToMany(JadwalUjian::class, 'jadwal_ujian_class');
    }
    public function usedInJadwal(){
        return $this->belongsTo(JadwalUjian::class, 'used_in_jadwal_id');
    }
    public function masterKategori(){
        return $this->belongsTo(Kategori::class,'kategori_id');
    }
}