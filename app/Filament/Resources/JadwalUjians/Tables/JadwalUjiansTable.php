<?php

namespace App\Filament\Resources\JadwalUjians\Tables;

use App\Models\JadwalUjian;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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
                    ->label('Nama Ujian')
                    ->searchable()
                    ->sortable(),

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
                    ->modalHeading(fn (Model $record): string => "Hapus Jadwal Ujian: {$record->judul_ujian}")
                    ->modalDescription('Apakah kamu yakin ingin menghapus jadwal ujian ini?')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Batal'),
                    Action::make('resetKodeAkses')
                      ->label('Reset Token')
                      ->icon('heroicon-o-key')
                      ->color('warning')
                      ->visible(fn(Model $record): string => "Reset Token: {$record->judul_ujian}")
                      ->requiresConfirmation()
                      ->modalHeading(fn(Model $record): string => "reset status login: {$record->name}")
                      ->modalDescription('kode akses baru akan dibuat')
                      ->action(function(Model $record): void{
                         do {
                            $kodeBaru = strtoupper(Str::random(6));
                         }while(JadwalUjian::where('kode_akses',$kodeBaru)->exists());

                        $expiredAt = now()->addMinutes(10);
                        $record->update([
                            'kode_akses' => $kodeBaru,
                            'kode_akses_expired_at' => $expiredAt,
                        ]);
                        
                        Notification::make()
                        ->title('Token Baru berhasil dibuat')
                        ->body("kode: {$kodeBaru} (berlaku s.d. " . $expiredAt->format('H:i:s') . ')')
                        ->success()
                        ->send();
                      })
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
