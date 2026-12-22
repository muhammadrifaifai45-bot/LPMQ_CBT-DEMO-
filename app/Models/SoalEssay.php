<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SoalEssay extends Model
{
   protected $fillable = [
        'peserta_id',
        'jadwal_ujian_id',
        'kategori',
        'pertanyaan',
        'jawaban',
        'kategori_id',
        'tingkat_kesulitan',
        'batch_import',
        'used_in_jadwal_id',
        'gambar',
        'deskripsi_gambar',
        'bobot_poin',
        'is_benar',
        'skor'
   ];   
   

   public function peserta(){
    return $this->belongsTo(Peserta::class);
   }

   public function JadwalUjian(){
    return $this->belongsTo(JadwalUjian::class);
   }

   public function usedInJadwal(){
      return $this->belongsTo(JadwalUjian::class, 'used_in_jadwal_id');
   }

   public function masterKategori(){
      return $this->belongsTo(Kategori::class, 'kategori_id');
   }
}
