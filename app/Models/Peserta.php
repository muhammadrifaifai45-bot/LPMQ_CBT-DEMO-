<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Hash;

class Peserta extends Model
{
    protected $table = 'pesertas';

    protected $fillable = [
        'nama',
        'email',
        'jabatan',
        'password',
        'password_plain',
        'nip',
        'unit_kerja',
        'tunantra',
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
            'tanggal_lahir' => 'date',
            'minta_reset_login' => 'boolean',
            'reset_diminta_at' => 'datetime'
        ];
    }

    protected function password(): Attribute
    {
        return Attribute::make(
            set: function (?string $value): array {
                if (blank($value)){
                    return [];
                }
                return [
                    'password' => Hash::needsRehash($value) ? Hash::make($value) : $value,
                    'password_plain' => $value
                ];
            },
        );
    }

    public function hasilUjians()
    {
        return $this->hasMany(HasilUjian::class);
    }
}