<?php

namespace App\Http\Controllers;

use App\Models\HasilUjian;
use App\Models\JadwalUjian;
use App\Models\Soal;
use Illuminate\Http\Request;

class HasilUjianController extends Controller
{
    private function normalisasiJawaban($nilai): array
    {
        if (is_array($nilai)) {
            $items = $nilai;
        } elseif (is_string($nilai) && trim($nilai) !== '') {
            $decoded = json_decode($nilai, true);
            $items = is_array($decoded) ? $decoded : explode(',', $nilai);
        } else {
            return [];
        }

        $items = array_map(fn ($v) => strtoupper(trim((string) $v)), $items);
        $items = array_values(array_unique(array_filter($items, fn ($v) => $v !== '')));
        sort($items);

        return $items;
    }

    // Dinda
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jadwal_ujian_id' => ['nullable', 'integer'],
            'peserta_id' => ['nullable', 'integer'],
            'waktu_mulai' => ['nullable', 'date'],
            'jawaban' => ['nullable', 'array'],
        ]);

        // mengambil data dari setiap column yang sedang berjalan (session)
        $pesertaid = $validated['peserta_id'] ?? session('ujian_peserta_id') ?? session('peserta_authen_id');
        $jadwalid = $validated['jadwal_ujian_id'] ?? session('ujian_jadwal_id') ?? session('jadwal_ujian_id');
        $jawabaninput = $validated['jawaban'] ?? [];

        $soalIds = session('ujian_soal_ids', array_keys($jawabaninput));
        $soals = Soal::whereIn('id', $soalIds)->get();

        $jumlahBenar = 0;
        $jumlahSalah = 0;

        foreach ($soals as $soal) {
            $jawabanPeserta = $this->normalisasiJawaban($jawabaninput[$soal->id] ?? null);
            $kunciJawaban = $this->normalisasiJawaban($soal->kunci_jawaban);

            if (!empty($kunciJawaban) && $jawabanPeserta === $kunciJawaban) {
                $jumlahBenar++;
            } else {
                $jumlahSalah++;
            }
        }

        $totalSoal = max($soals->count(), 1);
        $nilai = (int) round(($jumlahBenar / $totalSoal) * 100);
        $jadwal = JadwalUjian::find($jadwalid);
        $kkm = $jadwal->passing_grade ?? '75';
        $statusSeleksi = $nilai >= $kkm ? 'Lulus' : 'Tidak Lulus';

        $Hasil = HasilUjian::create([
            'jadwal_ujian_id' => $jadwalid,
            'peserta_id' => $pesertaid,
            'waktu_mulai' => $validated['waktu_mulai'] ?? session('ujian_mulai_at') ?? now(),
            'waktu_selesai' => now(),
            'jumlah_benar' => $jumlahBenar,
            'jumlah_salah' => $jumlahSalah,
            'nilai' => $nilai,
            'status_seleksi' => $statusSeleksi,
        ]);

        session(['hasil_ujian_id' => $Hasil->id]);

        return redirect()
            ->route('ujian.succes')
            ->with('hasil_ujian', $Hasil);
    }
}