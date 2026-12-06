<?php

namespace App\Filament\Resources\Soals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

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
                    ->limit(60)
                    ->wrap(),

                TextColumn::make('opsi_a')
                    ->label('Opsi A')
                    ->limit(30),

                TextColumn::make('opsi_b')
                    ->label('Opsi B')
                    ->limit(30),

                TextColumn::make('opsi_c')
                    ->label('Opsi C')
                    ->limit(30),

                TextColumn::make('opsi_d')
                    ->label('Opsi D')
                    ->limit(30),

                TextColumn::make('kunci_jawaban')
                    ->label('Kunci Jawaban')
                    ->badge()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}