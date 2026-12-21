<?php

namespace App\Filament\Resources\SoalEssays\Schemas;

use App\Models\Soal;
use App\Models\SoalEssay;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

use function Laravel\Prompts\textarea;

class SoalEssayForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('kategori')
                    ->label('Kategori Ujian')
                    ->options(fn() => Soal::query()
                        ->whereNotNull('kategori')
                        ->distinct()
                        ->pluck('kategori', 'kategori')
                        ->toArray())
                    ->searchable()
                    ->placeholder('Pilih Kategori Soal'),

                Textarea::make('pertanyaan')
                    ->label('Pertanyaan essay')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                Select::make('tingkat_kesulitan')
                    ->label('Tingkat Kesulitan')
                    ->options([
                        'mudah' => 'Mudah',
                        'sedang' => 'Sedang',
                        'susah' => 'Susah',
                    ])
                    ->default('sedang')
                    ->required(),

                TextInput::make('bobot_poin')
                    ->label('Bobot Poin')
                    ->numeric()
                    ->default(10)
                    ->minValue(1)
                    ->required(),

                FileUpload::make('gambar')
                    ->label('Gambar Soal (Opsional)')
                    ->image()
                    ->disk('public')
                    ->directory('soal-images')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']),

                Textarea::make('deskripsi_gambar')
                    ->label('Deskripsi Gambar (Opsional)')
                    ->rows(2),

                Textarea::make('jawaban')
                    ->label('Jawaban peserta')
                    ->rows(8)
                    ->disabled()
                    ->visible(fn(?SoalEssay $record) => $record !== null && $record->peserta_id !== null)
                    ->columnSpanFull(),

            ]);
    }
}
