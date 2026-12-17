<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    
    protected $fillable =[
        'nama',
    ];

    public function soals(): HasMany
    {
        return $this->hasMany(Soal::class, 'kategori', 'nama');
    }

    // public function SoalEssay(): HasMany{
    //     return $this->HasMany(SoalEssay::class);
    // }
}
