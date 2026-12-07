<?php

namespace App\Filament\Resources\JadwalUjians\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class JadwalUjianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul_ujian')
                    ->label('Judul Ujian')
                    ->required(),

                TextInput::make('kategori_soal')
                    ->label('Kategori Soal')
                    ->required(),

                DatePicker::make('tanggal_ujian')
                    ->label('Tanggal Ujian')
                    ->required(),

                TimePicker::make('waktu_mulai')
                    ->label('Waktu Mulai')
                    ->seconds(false)
                    ->required(),

                TextInput::make('durasi')
                    ->label('Durasi (Menit)')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                TextInput::make('kode_akses')
                    ->label('Kode Akses')
                    ->unique(ignoreRecord: true)
                    ->required(),

                TextInput::make('jumlah_soal')
                    ->label('Jumlah Soal')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                TextInput::make('passing_grade')
                    ->label('Passing Grade')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->required(),

                Toggle::make('is_active')
                    ->label('Aktifkan Jadwal Ujian')
                    ->default(false),
            ]);
    }
}
