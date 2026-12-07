<?php

namespace App\Filament\Resources\HasilUjians\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class HasilUjiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pesertas.nama')
                ->label('Nama Peserta')
                ->searchable()
                ->sortable(),
                TextColumn::make('pesertas.posisi')
                ->label('Posisi Pekerjaan')
                ->sortable()
                ->searchable(),
                TextColumn::make('jadwal_ujians.nama_ujian')
                ->label('Sesi Ujian')
                ->sortable()
                ->searchable(),
                TextColumn::make('jumlah_benar')
                ->label('jumlah Benar')
                ->sortable(),
                TextColumn::make('jumlah_salah')
                ->label('jumlah Salah')
                ->sortable(),
                TextColumn::make('nilai')
                ->label('Nilai Ujian')
                ->sortable(),
                TextColumn::make('status_seleksi')
                ->label('status')
                ->badge()
                ->color(fn (string $state): string => match ($state){
                    'Lolos' => 'Success',
                    'Tidak Lolos' => 'Danger',
                    'Proses' => 'Warning'
                }),
                TextColumn::make('waktu_selesai')
                ->label('Waktu Selesai')
                ->dateTime('d M Y, H:i')
                ->placeholder('Sedang Mengerjakan.....')
            ])
            ->defaultSort('nilai','desc')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                ViewAction::make(),
                DeleteAction::make()
                     ->modalHeading(fn (Model $record): string => "Hapus Hasil Ujian: {$record->jadwal_ujian_id}")
                    ->modalDescription('Apakah kamu yakin ingin menghapus Hasil ujian ini?')
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
