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
        'password_plain',
        'NIK',
        'jenis_kelamin',
        'tanggal_lahir',
        'minta_reset_login',
        'reset_diminta_at',
        'status_login',
        'kode_akses',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
            'minta_reset_login' => 'boolean',
            'reset_diminta_at' => 'datetime'
        ];
    }

    public function hasilUjians()
    {
        return $this->hasMany(HasilUjian::class);
    }
}