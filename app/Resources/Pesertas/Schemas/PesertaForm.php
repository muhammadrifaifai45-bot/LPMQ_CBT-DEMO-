<?php

namespace App\Filament\Resources\Pesertas\Schemas;

use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PesertaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),

                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),

                TextInput::make('nip')
                    ->label('NIP')
                    ->required(),

                TextInput::make('nama')
                    ->label('Nama')
                    ->required(),

                TextInput::make('jabatan')
                    ->label('Jabatan'),

                TextInput::make('unit_kerja')
                    ->label('Unit Kerja'),

                Radio::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-Laki',
                        'P' => 'Perempuan',
                    ])
                    ->required(),
            ]);
    }
}