<?php

namespace App\Filament\Resources\Pesertas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

use function Laravel\Prompts\table;

class PesertasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('NIK')
                    ->label('NIK')
                    ->searchable(),
                TextColumn::make('nama')
                    ->label('Nama')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('password')
                    ->label('Password'),
                    TextColumn::make('posisi')
                        ->label('posisi')
                        ->searchable(),
                TextColumn::make('status_login')
                ->label('Status Login')
                ->color(fn (?string $state):string => match ($state){
                    'nonaktif' => 'danger',
                    'aktif' => 'warning',
                    'done' => 'success'
                })
                ->badge()
                ->sortable(),
                TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->searchable(),
                TextColumn::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                ->modalHeading(fn (Model $record): string => "Hapus Peserta Ujian: {$record->nama}")
                    ->modalDescription('Apakah kamu yakin ingin menghapus Peserta ujian ini?'),
                ViewAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
