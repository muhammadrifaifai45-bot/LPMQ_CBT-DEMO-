<?php

namespace App\Filament\Resources\Soals\Schemas;

use App\Models\Kategori;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SoalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('kategori')
                    ->label('Kategori')
                    ->options(fn () => Kategori::query()
                        ->orderBy('nama')
                        ->pluck('nama', 'nama')
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('nama')
                            ->label('Nama Kategori')
                            ->required()
                            ->maxLength(255)
                            ->unique('kategoris', 'nama'),
                    ])
                    ->createOptionUsing(function (array $data): string {
                        $kategori = Kategori::firstOrCreate([
                            'nama' => trim($data['nama']),
                        ]);
                        return $kategori->nama;
                    })
                    ->required(),

                Textarea::make('pertanyaan')
                    ->label('Pertanyaan')
                    ->required()
                    ->rows(4)
                    ->extraInputAttributes([
                        'dir' => 'auto',
                    ])
                    ->columnSpanFull(),

                Select::make('tingkat_kesulitan')
                    ->label('Tingkat Kesulitan')
                    ->options([
                        'mudah' => 'Mudah',
                        'sedang' => 'Sedang',
                        'susah' => 'Susah',
                    ])
                    ->default('sedang')
                    ->required(),

                FileUpload::make('gambar')
                    ->label('Gambar Soal (Opsional)')
                    ->image()
                    ->disk('public')
                    ->directory('soal-images')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']),

                Textarea::make('deskripsi_gambar')
                    ->label('Deskripsi Gambar')
                    ->extraInputAttributes([
                        'oninvalid' => "this.setCustomValidity('Deskripsi gambar harus di isi dengan spesifik terkait gambar tersebut agar sistem bisa mengubah deskripsi gambar menjadi sebuah suara agar peserta tunanetra bisa melihat visual gambar melalui audio ')",
                        'oninput' => "this.setCustomValidity('')",
                    ])
                    ->helperText('Deskripsi Gambar Wajib di isi agar sistem mengubah deskripsi menjadi speaking(suara) agar peserta tunanetra bisa mengerjakan soal tersebut')
                    ->required(fn ($get): bool => filled($get('gambar')))
                    ->validationMessages([
                        'required_with' => 'Deskripsi Gambar wajib di isi (sangat di butuhkan bagi peserta tunanetra)'
                    ])
                    ->rows(3),

                Textarea::make('opsi_a')
                    ->label('Opsi A')
                    ->required()
                    ->rows(2)
                    ->extraInputAttributes([
                        'dir' => 'auto',
                    ]),

                Textarea::make('opsi_b')
                    ->label('Opsi B')
                    ->required()
                    ->rows(2)
                    ->extraInputAttributes([
                        'dir' => 'auto',
                    ]),

                Textarea::make('opsi_c')
                    ->label('Opsi C')
                    ->required()
                    ->rows(2)
                    ->extraInputAttributes([
                        'dir' => 'auto',
                    ]),

                Textarea::make('opsi_d')
                    ->label('Opsi D')
                    ->required()
                    ->rows(2)
                    ->extraInputAttributes([
                        'dir' => 'auto',
                    ]),

                Radio::make('kunci_jawaban')
                    ->label('Kunci Jawaban')
                    ->options([
                        'A' => 'A',
                        'B' => 'B',
                        'C' => 'C',
                        'D' => 'D',
                    ])
                    ->inline()
                    ->required(),
            ]);
    }
}
