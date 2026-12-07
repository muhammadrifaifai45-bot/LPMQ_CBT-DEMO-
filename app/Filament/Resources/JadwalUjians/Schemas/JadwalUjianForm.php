<?php

namespace App\Filament\Resources\JadwalUjians\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class JadwalUjianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul_ujian')
                    ->label('Nama Ujian')
                    ->required(),

                DatePicker::make('tanggal_ujian')
                    ->label('Tanggal Ujian')
                    ->required(),

                TimePicker::make('waktu_mulai')
                    ->label('Waktu Mulai')
                    ->seconds(false)
                    ->required(),

                TextInput::make('durasi')
                    ->label('Durasi (Menit)')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                TextInput::make('kode_akses')
                    ->label('Kode Akses')
                    ->unique(ignoreRecord: true)
                    ->default(fn (?string $operation): ?string => $operation === 'create'
                    ? strtoupper (Str::random(6))
                    : null)
                    ->suffixAction(
                        Action::make('generateKodeAkses')
                        ->icon('heroicon-o-arrow-path')
                        ->tooltip('Generate Kode (expired 10 Menit)')
                        ->action(function(Set $set): void {
                            $set('kode_akses', strtoupper(Str::random(6)));
                            $set('kode_akses_expired_at', now()->addMinute(10)->toDateTimeString());
                        })
                    ),
                
                DateTimePicker::make('kode_akses_expired_at')
                ->label('expired kode akses')
                ->default(fn(?string $operation): ?string => $operation === 'create'
                ? now()->addMinute(10)->toDateTimeString()
                : null
                )
                ->disabled()
                ->dehydrated(),

                TextInput::make('jumlah_soal')
                    ->label('Jumlah Soal')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                TextInput::make('passing_grade')
                    ->label('Passing Grade')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->required(),

            ]);
    }
}
