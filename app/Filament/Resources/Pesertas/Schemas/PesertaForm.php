<?php

namespace App\Filament\Resources\Pesertas\Schemas;

use App\Models\Peserta;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;
use Illuminate\Support\Str;

class PesertaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email')
                    ->required()
                    ->email()
                    ->unique(ignoreRecord: true)
                    ->validationMessages([
                        'email' => 'Format Email Tidak Valid',
                        'unique' => 'Email Sudah Terdaftar',
                    ])
                    ->maxLength(50),

                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                   ->default(function (?string $operation): ?string {
                        if ($operation !== 'create') {
                            return null;
                        }
                        $nextId = (Peserta::max('id') ?? 0) + 1;
                        $suffix = str_pad((string) random_int(0, 9999999), 7, '0', STR_PAD_LEFT);

                        return $nextId . $suffix;
                    })
                    ->disabled(fn (?string $operation): bool => in_array($operation, ['create','edit', 'view']))
                    ->dehydrated(fn (?string $state, ?string $operation): bool => $operation === 'create' && filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->afterStateHydrated(function (TextInput $component, ?string $operation, $record): void {
                        if (in_array($operation, ['edit', 'view'])) {
                            $component->state($record?->password_plain);
                        }
                    }),
                Hidden::make('password_plain')
                ->dehydrated(fn (?string $operation): bool => $operation === 'create'),

                TextInput::make('NIK')
                    ->label('NIK')
                    ->required()
                    ->mask(RawJs::make('return {mask: "0000000000000000"}'))
                    ->extraInputAttributes(['onkeypress' => 'return event.charCode >= 48 && event.charCode <= 57'])
                    ->minLength(16)
                    ->maxLength(16)
                    ->validationMessages([
                        'min' => 'NIK harus terdiri dari 16 digit.',
                        'max' => 'NIK harus terdiri dari 16 digit.',
                    ]),

                TextInput::make('nama')
                    ->label('Nama')
                    ->regex('/^[a-zA-Z\s]+$/')
                    ->required()
                    ->validationMessages(['regex' => 'Nama hanya boleh menggunakan huruf dan spasi.'])
                    ->maxLength(50),

                Select::make('posisi')
                    ->label('Posisi Pekerjaan')
                    ->placeholder('Pilih Posisi Pekerja')
                    ->options([
                        'IT' => 'Informasi Teknologi',
                        'TAFSIR' => 'Tafsir',
                        'PENTASHIH' => 'Pentashih',
                    ]),

                Radio::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ])
                    ->required(),

                DatePicker::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->required(),
            ]);
    }
}