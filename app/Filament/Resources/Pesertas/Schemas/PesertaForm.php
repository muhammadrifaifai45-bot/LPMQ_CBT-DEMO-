<?php

namespace App\Filament\Resources\Pesertas\Schemas;

use App\Models\Peserta;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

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
                    ->disabled(fn (?string $operation): bool => in_array($operation, ['create', 'edit', 'view']))
                    ->dehydrated(fn (?string $state, ?string $operation): bool => $operation === 'create' && filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->afterStateHydrated(function (TextInput $component, ?string $operation, $record): void {
                        if (in_array($operation, ['edit', 'view'])) {
                            $component->state($record?->password_plain);
                        }
                    }),

                TextInput::make('nip')
                    ->label('NIP')
                    ->required()
                    ->mask(RawJs::make('return {mask: "000000000000000000"}'))
                    ->extraInputAttributes(['onkeypress' => 'return event.charCode >= 48 && event.charCode <= 57'])
                    ->maxLength(30),

                TextInput::make('nama')
                    ->label('Nama')
                    ->regex('/^[a-zA-Z\s]+$/')
                    ->required()
                    ->validationMessages(['regex' => 'Nama hanya boleh menggunakan huruf dan spasi.'])
                    ->maxLength(50),

                Select::make('jabatan')
                    ->label('Jabatan')
                    ->placeholder('Pilih Jabatan')
                    ->options([
                        'kepala' => 'Kepala Subbag',
                        'kepala_bidang' => 'Kepala Bidang',
                        'staf' => 'STAF',
                    ]),
                Select::make('unit_kerja')
                    ->label('Unit Kerja')
                    ->placeholder('Pilih Unit Kerja')
                    ->options([
                        'IT' => 'Informasi Teknologi',
                        'PENTAFSIR' => 'PENTAFSIR',
                        'PENTASHIH' => 'PENTASHIH',
                    ]),

                Radio::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ])
                    ->required(),
                    // untuk mengaktifkan fitur kepada peserta yang memilki keterbatasan melihat
                    Toggle::make('tunantra')
                    ->label('Peserta Tunanetra')
                    ->helperText('jika aktif maka user yang di aktifkan memiliki fitur suara saat pemcaan soal dan petunjuk teknik khusus tunanetra')
                    ->default(false),
            ]);
    }
}