<?php

namespace App\Filament\Resources\JadwalUjians\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class JadwalUjiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex(),

                TextColumn::make('judul_ujian')
                    ->label('Judul Ujian')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategori_soal')
                    ->label('Kategori Soal')
                    ->searchable(),

                TextColumn::make('tanggal_ujian')
                    ->label('Tanggal')
                    ->date('d F Y')
                    ->sortable(),

                TextColumn::make('waktu_mulai')
                    ->label('Waktu')
                    ->time('H:i'),

                TextColumn::make('durasi')
                    ->label('Durasi')
                    ->suffix(' Menit'),

                TextColumn::make('kode_akses')
                    ->label('Kode Akses')
                    ->copyable(),

                TextColumn::make('jumlah_soal')
                    ->label('Jumlah Soal')
                    ->suffix(' Soal'),

                TextColumn::make('passing_grade')
                    ->label('Passing Grade')
                    ->suffix('%'),

                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->onColor('success')
                    ->offColor('danger'),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),

                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Jadwal Ujian')
                    ->modalDescription('Apakah kamu yakin ingin menghapus jadwal ujian ini?')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Batal'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
