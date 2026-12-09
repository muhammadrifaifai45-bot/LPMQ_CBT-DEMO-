<?php

namespace App\Filament\Resources\Pesertas\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

use function Laravel\Prompts\table;

class PesertasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('minta_reset_login','desc')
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
                    TextColumn::make('minta_reset_login')
                    ->label('Permintaan Reset')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'minta Reset' : '-')
                    ->color(fn(bool $state): string => $state ? 'warning' : 'gray')
                    ->sortable()
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('resetLogin')
                ->label('Reset Login')
                ->icon('heroicon-o-arrow-path')
                ->color('success')
                ->visible(fn(Model $record): bool => $record->status_login === 'aktif' || (bool) $record->minta_reset_login)
                ->requiresConfirmation()
                ->modalHeading(fn(Model $record): string => "reset status login: {$record->name}")
                ->modalDescription('Status Login Peserta akan dikembalikan menjadi nonaktif agar bisa masuk ujian kembali.')
                ->action(function(Model $record): void{
                    $record->update([
                        'status_login' => 'nonaktif',
                        'minta_reset_login' => false,
                        'reset_diminta_at' => null,
                    ]);
                    
                    Notification::make()
                    ->title('Status Login Berhasil diReset')
                    ->success()
                    ->send();
                }),
                EditAction::make(),
                DeleteAction::make()
                ->modalHeading(fn (Model $record): string => "Hapus Peserta Ujian: {$record->nama}")
                    ->modalDescription('Apakah kamu yakin ingin menghapus Peserta ujian ini?'),
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
