<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'pesertas';

    protected $fillable = [
        'nama',
        'email',
        'posisi',
        'password',
        'NIK',
        'jenis_kelamin',
        'tanggal_lahir',
        'status_login'
    ];

    public function hasilUjians(){
        return $this->hasMany(HasilUjian::class);
    }

    



}
