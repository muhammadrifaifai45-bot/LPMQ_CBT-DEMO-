<?php

namespace App\Filament\Resources\Pesertas\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PesertasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('minta_reset_login', 'desc')
            ->columns([
                TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nama')
                    ->label('Nama')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('password_plain')
                    ->label('Password'),

                TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit_kerja')
                    ->label('Unit Kerja')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status_login')
                    ->label('Status Login')
                    ->color(fn (?string $state): string => match ($state) {
                        'nonaktif' => 'danger',
                        'aktif' => 'warning',
                        'done' => 'success',
                        default => 'gray',
                    })
                    ->badge()
                    ->sortable(),

                TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->searchable(),

                    ToggleColumn::make('tunantra')
                    ->label('Peserta Tunantera'),
                    

                TextColumn::make('minta_reset_login')
                    ->label('Permintaan Reset')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Permintaan Reset' : '-')
                    ->color(fn (bool $state): string => $state ? 'warning' : 'gray')
                    ->tooltip(fn (Model $record): ?string => $record->minta_reset_login
                        ? 'Klik untuk konfirmasi reset akun peserta'
                        : null
                    )
                    ->action(
                        Action::make('konfirmasiResetDariKolom')
                            ->disabled(fn (Model $record): bool => ! $record->minta_reset_login)
                            ->requiresConfirmation()
                            ->modalHeading(fn (Model $record): string => "Reset akun peserta: {$record->nama}")
                            ->modalDescription('Peserta Mengajukan Reset Login. Klik Submit untuk mengubah status login menjadi nonaktif agar dapat masuk ujian kembali.')
                            ->modalSubmitActionLabel('submit reset')
                            ->action(function (Model $record): void {
                                if (! $record->minta_reset_login) {
                                    return;
                                }
                                $record->update([
                                    'status_login' => 'nonaktif',
                                    'minta_reset_login' => false,
                                    'reset_diminta_at' => null,
                                ]);
                                Notification::make()
                                    ->title("Akun {$record->nama} Berhasil diReset")
                                    ->success()
                                    ->send();
                            })
                    )
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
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