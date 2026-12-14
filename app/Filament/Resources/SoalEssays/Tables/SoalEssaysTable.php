<?php

namespace App\Filament\Resources\SoalEssays\Tables;

use Dflydev\DotAccessData\Data;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
// use Filament\Forms\Components\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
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

                TextColumn::make('pertanyaan')
                ->label('Pertanyaan')
                ->limit(50)
                ->wrap()
                ->searchable(),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->default('Umum')
                    ->searchable(),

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
                SelectFilter::make('jenis_data')
                    ->label('Tampilkan Data')
                    ->options([
                        'master'  => 'Master Soal (Buatan Admin)',
                        'peserta' => 'Rekaman Jawaban Peserta',
                    ])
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
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
