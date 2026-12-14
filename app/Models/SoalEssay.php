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
   ];   
   

   public function peserta(){
    return $this->belongsTo(Peserta::class);
   }

   public function JadwalUjian(){
    return $this->belongsTo(JadwalUjian::class);
   }
}
