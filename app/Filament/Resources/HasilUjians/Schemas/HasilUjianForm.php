<?php

namespace App\Filament\Resources\HasilUjians\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HasilUjianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('hasil_ujian_id')
                    ->label('Hasil Ujian')
                    // ->relationship('jadwal_ujian', 'nama_ujian') harus ada isi database jadwal
                    ->disabled(),
                Select::make('peserta_id')
                    ->label('Peserta')
                    // ->relationship('pesertas','nama') harusa ada data di db pesertas
                    ->disabled(),
                DateTimePicker::make('waktu_mulai')
                    ->label('Waktu Mulai Ujian')
                    ->disabled(),
                DateTimePicker::make('waktu_selesai')
                    ->label('Waktu Selesai Ujian')
                    ->disabled(),
                TextInput::make('jumlah_benar')
                    ->label('Jumlah Benar')
                    ->numeric()
                    ->disabled(),
                TextInput::make('jumlah_salah')
                    ->label('Jumlah Salah')
                    ->numeric()
                    ->disabled(),
                TextInput::make('nilai')
                    ->label('Nilai Ujian')
                    ->numeric()
                    ->disabled(),
                Select::make('status_seleksi')
                    ->label('Status Seleksi Ujian')
                    ->options([
                        'Proses' => 'proses',
                        'Lolos' => 'lolos', 
                        'Tidak Lolos' => 'tidak lolos',
                    ])
                    ->required(),
            ]);
    }
}
