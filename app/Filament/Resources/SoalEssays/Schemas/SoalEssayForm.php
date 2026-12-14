<?php

namespace App\Filament\Resources\SoalEssays\Schemas;

use App\Models\Soal;
use App\Models\SoalEssay;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
                ->options(fn () => Soal::query()
                ->whereNotNull('kategori')
                ->distinct()
                ->pluck('kategori','kategori')
                ->toArray())
                ->searchable()
                ->placeholder('Pilih Kategori Soal'),
                
                Textarea::make('pertanyaan')
                ->label('Pertanyaan essay')
                ->required()
                ->rows(4)
                ->columnSpanFull(),

                Textarea::make('Jawaban')
                ->label('Jawaban peserta')
                ->rows(8)
                ->disabled()
                ->visible(fn (?SoalEssay $record) => $record !==null && $record->peserta_id !== null)
                ->columnSpanFull(),


            ]);

            
    }
}
