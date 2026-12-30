<?php

namespace App\Filament\Resources\Soals\Tables;

use App\Models\Soal;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SoalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->orderByRaw('used_in_jadwal_id IS NOT NULL ASC')
                ->orderByDesc('id')
            )
            ->columns([
                TextColumn::make('batch_import')
                    ->label('Batch')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('usedInJadwal.judul_ujian')
                    ->label('History')
                    ->badge()
                   ->state(fn (Model $record): string => is_null($record->used_in_jadwal_id)
                        ? 'Belum Terpakai'
                        : 'Sudah Terpakai'
                    )
                    ->color(fn(Model $record): string => is_null($record->used_in_jadwal_id) ? 'success' : 'danger')
                    ->tooltip(fn (Model $record): ?string => $record->usedInJadwal
                    ? "Terakhir dipakai di: {$record->usedInJadwal->judul_ujian}"
                    : 'Soal ini Belum Pernah diPakai di jadwal mana pun')
                    ->action(
                        Action::make('lihatHistory')
                        ->modalHeading('Riwayat Penggunaan soal')
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup')
                        ->modalDescription(fn (Model $record): string=> $record->usedInJadwal
                        ? "Soal ini terakhir dipakai pada jadwal Ujian: \"{$record->usedInJadwal->judul_ujian}\"."
                        : 'Soal ini Belum pernah dipakai di jadwal ujian mana pun.'
                        )
                    ),

                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('tingkat_kesulitan')
                    ->label('Kesulitan')
                    ->badge()
                    ->default('sedang')
                    ->formatStateUsing(fn (?string $state): string => ucfirst($state ?? 'sedang'))
                    ->color(fn (?string $state): string => match (strtolower((string) $state)) {
                        'mudah' => 'success',
                        'susah' => 'danger',
                        default => 'warning',
                    })
                    ->sortable(),

                ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->disk('public')
                    ->square(),

                TextColumn::make('pertanyaan')
                    ->label('Pertanyaan')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('opsi_a')
                    ->label('Opsi A')
                    ->wrap(),

                TextColumn::make('opsi_b')
                    ->label('Opsi B')
                    ->wrap(),

                TextColumn::make('opsi_c')
                    ->label('Opsi C')
                    ->wrap(),

                TextColumn::make('opsi_d')
                    ->label('Opsi D')
                    ->wrap(),

                TextColumn::make('kunci_jawaban')
                    ->label('Kunci Jawaban')
                    ->badge()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('used_in_jadwal_id')
                    ->label('Status Pemakaian')
                    ->placeholder('Semua Soal')
                    ->options([
                        'belum_terpakai' => 'Belum Terpakai',
                        'sudah_terpakai' => 'Sudah Terpakai',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'belum_terpakai' => $query->whereNull('used_in_jadwal_id'),
                            'sudah_terpakai' => $query->whereNotNull('used_in_jadwal_id'),
                            default => $query,
                        };
                    }),

                SelectFilter::make('batch_import')
                    ->label('Batch Import')
                    ->options(fn () => Soal::query()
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

                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(fn () => Soal::query()
                        ->whereNotNull('kategori')
                        ->distinct()
                        ->pluck('kategori', 'kategori')
                        ->toArray()),
            ])
            ->recordActions([
                ViewAction::make(),

                EditAction::make(),

                DeleteAction::make()
                    ->modalHeading(fn (Model $record): string => "Hapus Soal Ujian: {$record->pertanyaan}")
                    ->modalDescription('Apakah kamu yakin ingin menghapus Soal ujian ini?')
                    ->visible(fn (Model $record): bool =>
                        is_null($record->used_in_jadwal_id)
                    ),
            ])
            ->toolbarActions([]);
    }
}
