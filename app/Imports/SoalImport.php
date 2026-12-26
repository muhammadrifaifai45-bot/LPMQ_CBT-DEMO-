<?php

namespace App\Imports;

use App\Models\Kategori;
use App\Models\Soal;
use App\Models\SoalEssay;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SoalImport implements ToCollection, WithHeadingRow
{
    public int $berhasilPg = 0;
    public int $berhasilEssay = 0;
    public array $gagal = [];
    public function __construct(
        protected string $batchImport
    ){}
    public function collection(Collection $rows): void
    {
        $kategoris = Kategori::query()
        ->get()
        ->mapWithKeys(fn(Kategori $k)=> [strtolower(trim($k->nama)) => $k]);

        foreach($rows as $index => $row){
            $baris = $index + 2; //-> baris pertama adalah headerr dari excel

            $kategoriRaw = trim((string) ($row['kategori']?? ''));
            $tipe = strtolower(trim((string) ($row['tipe']?? '')));
            $pertanyaan = trim((string) ($row['pertanyaan']?? ''));

            // melewati null line

            if($kategoriRaw === '' && $tipe === '' && $pertanyaan === ''){
                continue;
            }
            if($pertanyaan === ''){
                $this->gagal[] = "Baris {$baris}: Pertanyaan Kosong";
                continue;
            }
            $kategoriModel = $kategoris->get(strtolower($kategoriRaw));
            if(! $kategoriModel) {
                $this->gagal[] = "Baris {$baris}: kategori '{$kategoriRaw}' tidak ditemukan di table kategoris";
                continue;
            }
            if(! in_array($tipe, ['pg', 'essay'],true)){
                $this->gagal[] = "Baris {$baris}: tipe '{$tipe}' tidak valid (hanya Boleh PG dan ESSAY)";
                continue;
            }

            $levelRaw = strtolower(trim((string) ($row['tingkat_kesulitan'] ?? '')));
            $tingkatKesulitan = in_array($levelRaw, ['mudah', 'sedang', 'susah'], true) ? $levelRaw : 'sedang';

            $namaGambar = trim((string) ($row['nama_file_gambar'] ?? ''));
            $gambar = $namaGambar !== '' ? 'soal-images/' . basename($namaGambar) : null;
            $deskripsiGambarRaw = trim((string) ($row['deskripsi_gambar'] ?? ''));
            $deskripsiGambar = $deskripsiGambarRaw !== '' ? $deskripsiGambarRaw : null;

            // validation percabangan agar ketika file excel tersebut tidak memiliki  deskripsi gambar
            if ($gambar !== null && $gambar === null){
                $this->gagal[] = "Baris {$baris}: deskripsi_gambar Wajib di isi karna soal menyertakan ({$namaGambar}).";
                continue;
            }

            try {
                if($tipe === 'pg'){
                    $opsiA = trim((string) ($row['opsi_a']?? ''));
                    $opsiB = trim((string) ($row['opsi_b']?? ''));
                    $opsiC = trim((string) ($row['opsi_c']?? ''));
                    $opsiD = trim((string) ($row['opsi_d']?? ''));
                    $kunci = strtoupper(trim((string) ($row['kunci_jawaban'] ?? '')));

                    if($opsiA === '' || $opsiB === '' || $opsiC === '' || $opsiD === ''){
                        $this->gagal[] = "Baris {$baris}: opsi A-D untuk soal PG wajib diisi semua.";
                        continue;
                    }
                    if(! in_array($kunci, ['A','B','C','D'], true)){
                        $this->gagal[] = "Baris {$baris}: kunci_jawaban {$kunci} tidak valid (harus A, B, C, D).";
                        continue;
                    }

                    // Mengcreate soal dengan fitur import

                    Soal::create([
                        'kategori_id' => $kategoriModel->id,
                        'kategori' => $kategoriModel->nama,
                        'batch_import' => $this->batchImport,
                        'used_in_jadwal_id' => null,
                        'tipe' => 'pg',
                        'tingkat_kesulitan' => $tingkatKesulitan,
                        'pertanyaan' => $pertanyaan,
                        'opsi_a' => $opsiA,
                        'opsi_b' => $opsiB,
                        'opsi_c' => $opsiC,
                        'opsi_d' => $opsiD,
                        'kunci_jawaban' => $kunci,
                        'gambar' => $gambar,
                        'deskripsi_gambar' => $deskripsiGambar,
                    ]);
                    $this->berhasilPg++;
                }else{
                    // penilaian poin Essay dengan cara manual ga langsung terakumulasi dengan PG
                    $bobotRaw = $row['bobot_poin'] ?? null;
                    $bobotPoin = (is_numeric($bobotRaw) && (int) $bobotRaw > 0) ? (int) $bobotRaw : 10;

                    // membuat soal essay with excel
                    SoalEssay::create([
                      'peserta_id' => null,
                        'jadwal_ujian_id' => null,
                        'used_in_jadwal_id' => null,
                        'kategori_id' => $kategoriModel->id,
                        'kategori' => $kategoriModel->nama,
                        'batch_import' => $this->batchImport,
                        'tingkat_kesulitan' => $tingkatKesulitan,
                        'pertanyaan' => $pertanyaan,
                        'bobot_poin' => $bobotPoin,
                        'gambar' => $gambar,
                        'deskripsi_gambar' => $deskripsiGambar,
                    ]);
                    $this->berhasilEssay++;
                }
                // ketika error dan data gabisa disimpan dari excel ke database websoite CBT
            } catch(\Throwable $e){
                $this->gagal[] = "Baris {$baris}: gagal simpan ({$e->getMessage()}).";
            }
        }
    }
}
