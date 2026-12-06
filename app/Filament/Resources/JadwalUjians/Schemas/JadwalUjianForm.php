<?php

namespace App\Filament\Resources\JadwalUjians\Schemas;

use Filament\Forms\Components\TextInput;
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
                    ->required(),
            ]);
    }
}
