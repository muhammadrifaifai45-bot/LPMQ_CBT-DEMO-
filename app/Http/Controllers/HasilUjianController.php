<?php

namespace App\Http\Controllers;

use App\Models\HasilUjian;
use App\Models\Soal;
use Illuminate\Http\Request;

class HasilUjianController extends Controller
{
    //Dinda 
    public function store(Request $request)
    {
        $validated=$request->validate([
            'jadwal_ujian_id' => ['required','integer'],
            'peserta_id' => ['required', 'integer'],
            'waktu_dimulai' => ['nullable','date'],
            'jawaban' => ['required', 'array'],
        ]);

        $soalIds = array_keys($validated['jawaban']);
        $soals = Soal::whereIn('id', $soalIds)->get();

        $jumlahBenar = 0;
        $jumlahSalah = 0;

        foreach ($soals as $soal) {
            $jawabanPeserta = $validated['jawaban'][$soal->id] ?? null;

            if ($jawabanPeserta !== null && (string) $jawabanPeserta === (string) $soal->kunci_jawaban) {
                $jumlahBenar++;
            }else{
                $jumlahSalah++;
            }
        }

        $totalSoal = max($soals->count(), 1);
        $nilai = (int) round(($jumlahBenar / $totalSoal) * 100);
        $kkm = 75;
        $statusSeleksi = $nilai >= $kkm ? 'Lulus' : 'Tidak Lulus';

        $Hasil = HasilUjian::create([
            'jadwal_ujian_id' => $validated['jadwal_ujian_id'],
            'peserta_id' => $validated['peserta-id'],
            'waktu_mulai' => $validated['waktu_mulai'] ?? now(),
            'waktu_selesai' => now(),
            'jumlah_benar' => $jumlahBenar,
            'jumlah_salah' => $jumlahSalah,
            'nilai' => $nilai,
            'status_seleksi' => $statusSeleksi,
        ]);

        return redirect()
        ->route('ujian.succes')
        ->with('hasil_ujian', $Hasil);

    }
}
