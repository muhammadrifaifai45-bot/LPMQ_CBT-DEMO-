<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Override;

class TemplateSoalExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return[
            'kategori',
            'tipe',
            'tingkat_kesulitan',
            'pertanyaan',
            'opsi_a',
            'opsi_b',
            'opsi_c',
            'opsi_d',
            'kunci_jawaban',
            'bobot_poin',
            'nama_file_gambar',
            'deskripsi_gambar',
        ];
    }

    #[Override]
    public function array(): array
    {
        return[
            [
                'Wawasan Agama',
                'pg',
                'mudah',
                'Contoh Soal PG: Nabi Pertama adalah',
                'Nabi Adam',
                'Nabi Muhammad',
                'Nabi Isa',
                'Nabi Ibrahim',
                'A',
                '',
                '',
                '',
            ],
            [
                'Wawasan Agama',
                'essay',
                'susah',
                'Contoh Soal Essay: Kenapa Nabi Muhammad Mendapatkan Gelar Al-Amin',
                '',
                '',
                '',
                '',
                '',
                '10',
                '',
                '',
            ],
        ];
    }
}
