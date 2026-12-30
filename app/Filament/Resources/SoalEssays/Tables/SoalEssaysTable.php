<?php

namespace App\Filament\Resources\SoalEssays\Tables;

use App\Models\SoalEssay;
use Dflydev\DotAccessData\Data;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Tables\Columns\ImageColumn;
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
            ->modifyQueryUsing(
                fn(Builder $query) => $query
                    ->orderByRaw('used_in_jadwal_id IS NOT NULL ASC')
                    ->orderByDesc('id')
            )
            ->columns([
                TextColumn::make('peserta.nama')
                    ->label('Nama peserta')
                    ->default('Master soal')
                    ->badge()
                    ->color(fn(?string $state): string => $state === 'Master soal' ? 'info' : 'success')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jadwalUjian.judul_ujian')
                    ->label('Jadwal Ujian')
                    ->default('-')
                    ->sortable(),

                TextColumn::make('batch_import')
                    ->label('batch')
                    ->visible(fn($livewire): bool => $livewire->activeTab === 'bank_soal')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('usedInJadwal.judul_ujian')
                    ->label('History')
                    ->badge()
                    ->visible(fn($livewire): bool => $livewire->activeTab === 'bank_soal')
                    ->state(fn(SoalEssay $record): string => match (true) {
                        ! is_null($record->peserta_id) => '-',
                        is_null($record->used_in_jadwal_id) => 'Belum Terpakai',
                        default => 'Sudah Terpakai',
                    })
                    ->color(fn(SoalEssay $record): string => match (true) {
                        ! is_null($record->peserta_id) => 'gray',
                        is_null($record->used_in_jadwal_id) => 'success',
                        default => 'danger',
                    })
                    ->tooltip(fn(SoalEssay $record): ?string => match (true) {
                        ! is_null($record->peserta_id) => null,
                        $record->usedInJadwal !== null => "Terakhir dipakai di: {$record->usedInJadwal->judul_ujian}",
                        default => 'Soal ini belum pernah dipakai di jadwal mana pun.',
                    })
                    ->action(
                        Action::make('lihatHistory')
                            ->modalHeading('Riwayat Penggunaan Soal Essay')
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Tutup')
                            ->modalDescription(fn(SoalEssay $record): string => match (true) {
                                ! is_null($record->peserta_id) => 'Ini adalah rekaman jawaban peserta.',
                                $record->usedInJadwal !== null => "Soal ini terakhir dipakai pada jadwal ujian: \"{$record->usedInJadwal->judul_ujian}\".",
                                default => 'Soal ini belum pernah dipakai di jadwal ujian mana pun.',
                            })
                    ),

                ImageColumn::make('gambar')
                ->label('Gambar')
                ->disk('public')
                ->square(),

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
                    ->color(fn(?string $state): string => match (strtolower((string) $state)) {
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
                TextColumn::make('is_benar')
                    ->label('Status Koreksi')
                    ->badge()
                    ->visible(fn ($livewire): bool => $livewire->activeTab !== 'bank_soal')
                    ->state(function (SoalEssay $record): string {
                        if ($record->peserta_id === null) {
                            return 'Master Soal';
                        }
                        if ($record->is_benar === null) {
                            return 'Belum Dicek';
                        }
                        return $record->is_benar ? 'Benar' : 'Salah';
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'Benar' => 'success',
                        'Salah' => 'danger',
                        'Belum Dicek' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('skor')
                    ->label('Skor')
                    ->visible(fn ($livewire): bool => $livewire->activeTab !== 'bank_soal')
                    ->placeholder('-'),

            ])
            ->filters([


                SelectFilter::make('batch_import')
                    ->label('Batch Import')
                    ->options(fn() => SoalEssay::query()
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
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'master' => $query->whereNull('peserta_id'),
                            'peserta' => $query->whereNotNull('peserta_id'),
                            default => $query,
                        };
                    }),


            ])
            ->recordActions([
                Action::make('cek_jawaban')
                    ->label('Cek Jawaban')
                    ->icon('heroicon-o-check-badge')
                    ->color('warning')
                    ->visible(fn(SoalEssay $record): bool => $record->peserta_id !== null)
                    ->fillForm(fn(SoalEssay $record): array => [
                        'pertanyaan' => $record->pertanyaan,
                        'jawaban' => $record->jawaban,
                        'is_benar' => $record->is_benar,
                    ])
                    ->form([
                        Textarea::make('pertanyaan')
                            ->label('Pertanyaan')
                            ->disabled()
                            ->rows(3),

                        Textarea::make('jawaban')
                            ->label('Jawaban Peserta')
                            ->disabled()
                            ->rows(6),

                        ToggleButtons::make('is_benar')
                            ->label('Hasil Pemeriksaan')
                            ->boolean('Benar', 'Salah')
                            ->icons([
                                true => 'heroicon-o-check-circle',
                                false => 'heroicon-o-x-circle',
                            ])
                            ->colors([
                                true => 'success',
                                false => 'danger',
                            ])
                            ->inline()
                            ->required(),
                    ])
                    ->action(function (SoalEssay $record, array $data): void {
                        $skor = $data['is_benar'] ? ($record->bobot_poin ?? 0) : 0;

                        $record->update([
                            'is_benar' => $data['is_benar'],
                            'skor' => $skor,
                        ]);
                    }),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
