<?php

namespace App\Filament\Resources\Pesertas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

use function Laravel\Prompts\datepicker;

class PesertaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('NIK')
                    ->label('NIK')
                    ->required()
                    ->maxLength(16),
                TextInput::make('nama')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('posisi')
                    ->label('Posisi Pekerjaan')
                    ->maxLength(50)
                    ->required(),
                TextInput::make('email')
                    ->label('Email')
                    ->required()
                    ->maxLength(255),
                TextInput::make('password')
                    ->label('Password')
                    ->required()
                    ->maxLength(100),
                    Select::make('kriteria_ujian')
                        ->label('Kriteria Ujian')
                        ->options([
                            'U' => 'Pengetahuan Umum',
                            'T' => 'Pengetahuan Teknis',
                            'L' => 'Literasi',
                        ])
                        ->required(),
                Radio::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ])
                    ->required(),
                    DatePicker::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->required(),
                    ]);
                    
    }
}
