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
        'kunci_jawaban',
    ];

    protected function casts(): array
    {
        return [
            'kunci_jawaban' => 'array',
        ];
    }

    public function jadwalUjians(){
        return $this->belongsToMany(JadwalUjian::class, 'jadwal_ujian_class');
    }
}