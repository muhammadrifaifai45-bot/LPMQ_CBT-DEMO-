<?php

namespace App\Filament\Resources\Soals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SoalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pertanyaan')
                    ->label('Pertanyaan')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('opsi_a')
                    ->label('Opsi A')
                    ->wrap(),

                TextColumn::make('opsi_b')
                    ->label('Opsi B')
                    ->wrap(),

                TextColumn::make('opsi_c')
                    ->label('Opsi C')
                    ->wrap(),

                TextColumn::make('opsi_d')
                    ->label('Opsi D')
                    ->wrap(),

                TextColumn::make('kunci_jawaban')
                    ->label('Kunci Jawaban')
                    ->badge()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(fn () => \App\Models\Soal::query()
                        ->whereNotNull('kategori')
                        ->distinct()
                        ->pluck('kategori', 'kategori')
                        ->toArray()),
            ])
            ->recordActions([
                EditAction::make(),
                ViewAction::make(),
                DeleteAction::make()
                ->modalHeading(fn (Model $record): string => "Hapus Soal Ujian: {$record->pertanyaan}")
                    ->modalDescription('Apakah kamu yakin ingin menghapus Soal ujian ini?')
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}