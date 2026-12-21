<?php

namespace App\Filament\Resources\SoalEssays\Tables;

use App\Models\SoalEssay;
use Dflydev\DotAccessData\Data;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
// use Filament\Forms\Components\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
class SoalEssaysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('peserta.nama')
                ->label('Nama peserta')
                ->default('Master soal')
                ->badge()
                ->color(fn(?string $state): string => $state ==='Master soal' ? 'info' : 'success')
                ->searchable()
                ->sortable(),

                TextColumn::make('jadwalUjian.judul_ujian')
                ->label('Jadwal Ujian')
                ->default('-')
                ->sortable(),

                TextColumn::make('batch_import')
                ->label('batch')
                ->placeholder('-')
                ->searchable(),

                TextColumn::make('usedInJadwal.judul_ujian')
                ->label('Status')
                ->badge()
                ->default(fn ($record): string => is_null($record->peserta_id) ? 'Tersedia' : '-')
                    ->color(fn ($record): string => match (true) {
                        ! is_null($record->peserta_id) => 'gray',
                        is_null($record->used_in_jadwal_id) => 'success',
                        default => 'danger',
                    }),

                TextColumn::make('pertanyaan')
                ->label('Pertanyaan')
                ->limit(50)
                ->wrap()
                ->searchable(),

                TextColumn::make('kategori')
                ->label('Kategori')
                ->default('Umum')
                ->searchable(),

                TextColumn::make('tingkat_kesulitan')
                ->label('Kesulitan')
                ->badge()
                ->default('sedang')
                ->formatStateUsing(fn(?string $state): string => ucfirst($state ?? 'sedang'))
                ->color(fn(?string $state): string => match(strtolower((string) $state)){
                    'mudah' => 'success',
                    'susah' => 'danger',
                    default => 'warning'
                })
                ->sortable(),

                TextColumn::make('bobot_poin')
                ->label('Poin')
                ->default(10)
                ->sortable(),

                TextColumn::make('jawaban')
                ->label('Jawaban Peserta')
                ->default('(Belum ada jawaban / Master Soal)')
                ->limit(60)
                ->wrap()
                ->searchable(),

                TextColumn::make('updated_at')
                ->label('Terakhir Diperbarui')
                ->dateTime('d M Y H:i')
                ->sortable(),
        
            ])
            ->filters([
                TernaryFilter::make('used_in_jadwal_id')
                ->label('Status Pemakaian')
                ->placeholder('Semua Soal')
                ->trueLabel('Sudah Terpakai')
                ->falseLabel('Tersedia (belum dipakai)')
                ->nullable()
                ->default(false),

                
                SelectFilter::make('batch_import')
                ->label('Batch Import')
                ->options(fn () => SoalEssay::query()
                ->whereNull('peserta_id')
                ->whereNotNull('batch_import')
                ->distinct()
                ->orderByDesc('batch_import')
                ->pluck('batch_import', 'batch_import')
                ->toArray()),

                SelectFilter::make('tingkat_kesulitan')
                 ->label('Tingkat Kesulitan')
                ->options([
                    'mudah' => 'Mudah',
                    'sedang' => 'Sedang',
                    'susah' => 'Susah',
                    ]),

                SelectFilter::make('jenis_data')
                    ->label('Tampilkan Data')
                    ->options([
                        'master'  => 'Master Soal (Buatan Admin)',
                        'peserta' => 'Rekaman Jawaban Peserta',
                    ])
                    ->default('master')
                    ->query(function(Builder $query, array $data): Builder{
                        return match ($data['value'] ?? null){
                            'master' => $query->whereNull('peserta_id'),
                            'peserta' => $query->whereNotNull('peserta_id'),
                            default => $query,
                        };
                    })
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record): bool => is_null($record->used_in_jadwal_id)),
                DeleteAction::make()
                    ->visible(fn ($record): bool => is_null($record->used_in_jadwal_id)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
