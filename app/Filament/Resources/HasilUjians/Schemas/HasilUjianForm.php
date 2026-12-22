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
                Select::make('jadwal_ujian_id')
                    ->label('Sesi Ujian')
                    ->relationship('jadwalUjian', 'judul_ujian') 
                    ->disabled(),
                Select::make('peserta_id')
                    ->label('Peserta')
                    ->relationship('peserta','nama')
                    ->disabled(),
                Select::make('peserta_jabatan')
                    ->label('Jabatan')
                    ->relationship('peserta','jabatan')
                    ->disabled(),
                Select::make('peserta_unit_kerja')
                    ->label('Unit Kerja')
                    ->relationship('peserta','unit_kerja')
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
                        'Proses' => 'Proses',
                        'Selesai' => 'Selesai Ujian', 
                        'Belum Selesai' => 'Belum Selesai Ujian',
                    ])
                    ->disabled(),
            ]);
    }
}
