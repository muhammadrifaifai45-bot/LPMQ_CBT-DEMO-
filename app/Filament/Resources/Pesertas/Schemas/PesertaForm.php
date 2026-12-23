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
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->validationMessages([
                        'required' => 'Email wajib diisi.',
                        'email' => 'Format email tidak valid.',
                        'unique' => 'Email sudah terdaftar.',
                        'max' => 'Email maksimal 50 karakter.',
                    ]),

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
                    ->disabled(fn(?string $operation): bool => in_array($operation, ['create', 'edit', 'view']))
                    ->dehydrated(fn(?string $state, ?string $operation): bool => $operation === 'create' && filled($state))
                    ->required(fn(string $operation): bool => $operation === 'create')
                    ->afterStateHydrated(function (TextInput $component, ?string $operation, $record): void {
                        if (in_array($operation, ['edit', 'view'])) {
                            $component->state($record?->password_plain);
                        }
                    }),

                TextInput::make('nip')
                    ->label('NIP')
                    ->required()
                    ->minLength(18)
                    ->maxLength(18)
                    ->regex('/^\d{18}$/')
                    ->unique(ignoreRecord: true)
                    ->extraInputAttributes([
                        'inputmode' => 'numeric',
                        'maxlength' => 18,
                        'oninput' => "this.value = this.value.replace(/[^0-9]/g, '').slice(0, 18);",
                    ])
                    ->placeholder('Masukkan 18 digit NIP')
                    ->validationMessages([
                        'required' => 'NIP wajib diisi.',
                        'min' => 'NIP harus tepat 18 digit angka.',
                        'max' => 'NIP harus tepat 18 digit angka.',
                        'regex' => 'NIP harus berupa tepat 18 digit angka (tidak boleh kurang atau lebih).',
                        'unique' => 'NIP sudah terdaftar.',
                    ]),


                TextInput::make('nama')
                    ->label('Nama')
                    ->required()
                    ->minLength(3)
                    ->maxLength(50)
                    ->regex('/^[a-zA-Z\s]+$/')
                    ->validationMessages([
                        'required' => 'Nama wajib diisi.',
                        'min' => 'Nama minimal 3 karakter.',
                        'max' => 'Nama maksimal 50 karakter.',
                        'regex' => 'Nama hanya boleh menggunakan huruf dan spasi.',
                    ]),

                Select::make('jabatan')
                    ->label('Jabatan')
                    ->placeholder('Pilih Jabatan')
                    ->required()
                    ->in(['kepala', 'kepala_bidang', 'staf'])
                    ->options([
                        'kepala' => 'Kepala Subbag',
                        'kepala_bidang' => 'Kepala Bidang',
                        'staf' => 'STAF',
                    ])
                    ->validationMessages([
                        'required' => 'Jabatan wajib dipilih.',
                        'in' => 'Pilihan jabatan tidak valid.',
                    ]),

                Select::make('unit_kerja')
                    ->label('Unit Kerja')
                    ->placeholder('Pilih Unit Kerja')
                    ->required()
                    ->in(['IT', 'PENTAFSIR', 'PENTASHIH'])
                    ->options([
                        'IT' => 'Informasi Teknologi',
                        'PENTAFSIR' => 'PENTAFSIR',
                        'PENTASHIH' => 'PENTASHIH',
                    ])
                    ->validationMessages([
                        'required' => 'Unit kerja wajib dipilih.',
                        'in' => 'Pilihan unit kerja tidak valid.',
                    ]),

                Radio::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->required()
                    ->in(['L', 'P'])
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ])
                    ->validationMessages([
                        'required' => 'Jenis kelamin wajib dipilih.',
                        'in' => 'Pilihan jenis kelamin tidak valid.',
                    ]),

                // Untuk mengaktifkan fitur kepada peserta yang memiliki keterbatasan melihat
                Toggle::make('tunantra')
                    ->label('Peserta Tunanetra')
                    ->helperText('Jika aktif, maka user yang diaktifkan memiliki fitur suara saat pembacaan soal dan petunjuk teknis khusus tunanetra.')
                    ->default(false),
            ]);
    }
}
