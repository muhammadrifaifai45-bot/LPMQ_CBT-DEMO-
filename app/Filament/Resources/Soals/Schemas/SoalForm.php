<?php

namespace App\Filament\Resources\Soals\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SoalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('kategori')
                    ->label('Kategori')
                    ->placeholder('Select Kategori')
                    ->options([
                        'TWK' => 'Tes Wawasan Kebangsaan',
                        'TIU' => 'Tes Intelegensi Umum', 
                        'TKP' => 'Tes Karakteristik Pribadi',
                    ])
                    ->required(),

                Textarea::make('pertanyaan')
                    ->label('Pertanyaan')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                TextInput::make('opsi_a')
                    ->label('Opsi A')
                    ->required()
                    ->maxLength(255),

                TextInput::make('opsi_b')
                    ->label('Opsi B')
                    ->required()
                    ->maxLength(255),

                TextInput::make('opsi_c')
                    ->label('Opsi C')
                    ->required()
                    ->maxLength(255),

                TextInput::make('opsi_d')
                    ->label('Opsi D')
                    ->required()
                    ->maxLength(255),

                Select::make('kunci_jawaban')
                    ->label('Kunci Jawaban')
                    ->placeholder('Select Kunci Jawaban')
                    ->options([
                        'A' => 'A',
                        'B' => 'B',
                        'C' => 'C',
                        'D' => 'D',
                    ])
                    ->required(),
            ]);
    }
}