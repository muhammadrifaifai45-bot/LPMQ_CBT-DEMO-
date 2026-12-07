<?php

namespace App\Filament\Resources\Soals\Schemas;

use App\Models\Kategori;
use Filament\Forms\Components\CheckboxList;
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
                    ->options(fn () => Kategori::query()
                        ->orderBy('nama')
                        ->pluck('nama', 'nama')
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('nama')
                            ->label('Nama Kategori')
                            ->required()
                            ->maxLength(255)
                            ->unique('kategoris', 'nama'),
                    ])
                    ->createOptionUsing(function (array $data): string {
                        $kategori = Kategori::firstOrCreate([
                            'nama' => trim($data['nama']),
                        ]);

                        return $kategori->nama;
                    })
                    ->required(),

                Textarea::make('pertanyaan')
                    ->label('Pertanyaan')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                TextInput::make('opsi_a')
                    ->label('Opsi A')
                    ->required(),

                TextInput::make('opsi_b')
                    ->label('Opsi B')
                    ->required(),

                TextInput::make('opsi_c')
                    ->label('Opsi C')
                    ->required(),

                TextInput::make('opsi_d')
                    ->label('Opsi D')
                    ->required(),

                CheckboxList::make('kunci_jawaban')
                    ->label('Kunci Jawaban')
                    ->placeholder('Select Kunci Jawaban')
                    ->options([
                        'A' => 'A',
                        'B' => 'B',
                        'C' => 'C',
                        'D' => 'D',
                    ])
                    ->columns(4)
                    ->required(),
            ]);
    }
}