<?php

namespace App\Filament\Resources\HasilUjians\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class HasilUjiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('peserta.tunantra')
                    ->label('Tunanetra')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
                TextColumn::make('peserta.nama')
                    ->label('Nama Peserta')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('peserta.jabatan')
                    ->label('Jabatan')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('peserta.unit_kerja')
                    ->label('Unit Kerja')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('jadwalUjian.judul_ujian')
                    ->label('Sesi Ujian')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('jumlah_benar')
                    ->label('Jumlah Benar')
                    ->sortable(),

                TextColumn::make('jumlah_salah')
                    ->label('Jumlah Salah')
                    ->sortable(),

                TextColumn::make('nilai')
                    ->label('Nilai Ujian')
                    ->sortable(),

                TextColumn::make('status_seleksi')
                    ->label('Status')
                    ->state(fn (Model $record): string =>
                        $record->waktu_selesai !== null
                            ? 'Selesai Ujian'
                            : '-'
                    )
                    ->badge()
                    ->color(fn (string $state): string =>
                        $state === 'Selesai Ujian' ? 'success' : 'gray'
                    ),

                TextColumn::make('waktu_selesai')
                    ->label('Waktu Selesai')
                    ->dateTime('d M Y, H:i')
                    ->placeholder('-'),
                    
                TextColumn::make('total_poin_essay_sum')
                ->label('Poin Essay')
                ->default(0)
                ->numeric(decimalPlaces: 0)
                ->sortable(),
            ])
            ->defaultSort('nilai', 'desc')
            ->filters([])
            ->recordActions([
                EditAction::make(),
                ViewAction::make(),
                DeleteAction::make()
                    ->modalHeading(fn (Model $record): string => "Hapus Hasil Ujian: {$record->jadwal_ujian_id}")
                    ->modalDescription('Apakah kamu yakin ingin menghapus Hasil ujian ini?'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
