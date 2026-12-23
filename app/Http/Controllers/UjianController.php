<?php

namespace App\Http\Controllers;

use App\Models\HasilUjian;
use App\Models\JadwalUjian;
use App\Models\Kategori;
use App\Models\Peserta;
use App\Models\Soal;
use App\Models\SoalEssay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UjianController extends Controller
{
    /**
     * Memulai ujian berdasarkan jadwal yang sudah divalidasi.
     */
    public function mulaiUjian(Request $request)
    {
        $peserta = Peserta::find(session('peserta_authen_id'));


        if (! $peserta) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login ulang.',
            ], 401);
        }

        $jadwal = JadwalUjian::find(session('jadwal_ujian_id'));

        if (! $jadwal) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal ujian tidak ditemukan. Silakan validasi token ulang.',
            ], 404);
        }

        if (! $jadwal->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal ujian belum aktif.',
            ], 403);
        }
        if (
            ! $jadwal->kode_akses_expired_at ||
            now()->greaterThanOrEqualTo($jadwal->kode_akses_expired_at)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Kode akses sudah kedaluwarsa.',
            ], 410);
        }

        $hasil = HasilUjian::where('peserta_id', $peserta->id)
            ->where('jadwal_ujian_id', $jadwal->id)
            ->first();

        if ($hasil && $hasil->waktu_selesai) {
            return response()->json([
                'success' => false,
                'message' => 'Ujian sudah diselesaikan.',
            ], 403);
        }

        if (! $hasil) {
            $hasil = HasilUjian::create([
                'peserta_id' => $peserta->id,
                'jadwal_ujian_id' => $jadwal->id,
                'waktu_mulai' => now(),
            ]);
        }

        // $kategoris = Kategori::orderBy('id')->get();
        $posisipeserta = strtoupper(trim((string) $peserta->unit_kerja));

        // untuk menampilkan soal umum general ke semuanya 
        $kategoris = Kategori::where(function($query) use ($posisipeserta){
            $query->whereRaw('UPPER(TRIM(nama)) = ?', ['UMUM']);

            if($posisipeserta !== ''){
                $query->orWhereRaw('UPPER(TRIM(nama)) = ?', [$posisipeserta]);
            }
        })
        ->orderby('id')
        ->get();

        if($kategoris->isEmpty()){
            $kategoris = Kategori::orderBy('id')->get();
        }
        
        $kategoriDiizinkan = $kategoris
        ->pluck('nama')
        ->map(fn($nama) => strtoupper(trim((string) $nama)))
        ->toArray();
        
        $sections = [];
        $sessionSoalKey = "ujian_soal_ids_{$peserta->id}_{$jadwal->id}";
        $sessionEssayKey = "ujian_essay_ids_{$peserta->id}_{$jadwal->id}";
        $soalTersimpan = session($sessionSoalKey, []);
        $essayTersimpan = session($sessionEssayKey, null);
        $batasSoal = (int) $jadwal->jumlah_soal;
        $jumlahKategoriPG = $kategoris->count();


       

        $adasoalkategorilain = ! empty($soalTersimpan) && Soal::whereIn('id',$soalTersimpan)
        ->get()
        ->contains(fn($s) => ! in_array(strtoupper(trim((string) $s->kategori)), $kategoriDiizinkan));

         // Reset session lama jika admin mengubah jumlah_soal
        $haveMasterEssay = SoalEssay::whereNull('peserta_id')->where(function ($q) use ($kategoriDiizinkan){
            $q->whereNull('kategori')
                ->orWhereIn(\Illuminate\Support\Facades\DB::raw('UPPER(TRIM(kategori))'), $kategoriDiizinkan);
        })
        ->exists();

        $totalSessionRightNow = count($soalTersimpan) + (is_array($essayTersimpan) ? count($essayTersimpan) : 0);

        if (
            $adasoalkategorilain ||
            ($batasSoal > 0 && $totalSessionRightNow !== $batasSoal) ||
            (is_array($essayTersimpan) && empty($essayTersimpan) && $haveMasterEssay && $batasSoal > 1)
        ) {
            $soalTersimpan = [];
            $essayTersimpan = null;
        }

              // Ambil soal essay secara acak
        $masterEssay = collect();
        if (is_array($essayTersimpan)) {
            if (! empty($essayTersimpan)) {
                $essayById = SoalEssay::whereNull('peserta_id')
                    ->whereIn('id', $essayTersimpan)
                    ->get(['id', 'kategori', 'pertanyaan', 'gambar', 'deskripsi_gambar'])
                    ->keyBy('id');

                $masterEssay = collect($essayTersimpan)
                    ->map(fn ($id) => $essayById->get($id))
                    ->filter()
                    ->values();
            }
               } else {
            $queryEssay = SoalEssay::whereNull('peserta_id');

            // Cek apakah jadwal ini sudah punya master essay sendiri
            $essayDiJadwal = SoalEssay::whereNull('peserta_id')
                ->where('jadwal_ujian_id', $jadwal->id)
                ->exists();

            if ($essayDiJadwal) {
                // HANYA ambil master essay milik jadwal ini
                $queryEssay->where('jadwal_ujian_id', $jadwal->id);
            } else {
                // Fallback hanya jika admin belum menetapkan essay di jadwal
                $queryEssay->whereNull('jadwal_ujian_id')
                    ->where(function ($q) use ($kategoriDiizinkan) {
                        $q->whereNull('kategori')
                            ->orWhereIn(DB::raw('UPPER(TRIM(kategori))'), $kategoriDiizinkan);
                    });

                if (! empty($jadwal->kategori_soal) && (clone $queryEssay)->where('kategori', $jadwal->kategori_soal)->exists()) {
                    $queryEssay->where('kategori', $jadwal->kategori_soal);
                }
            }

            $queryEssay->inRandomOrder();

            if ($batasSoal > 0) {
                $soalPG = Soal::whereIn('kategori', $kategoris->pluck('nama'))
                    ->where('used_in_jadwal_id', $jadwal->id)
                    ->exists();

                if ($soalPG) {
                    $maxEssay = $batasSoal > $jumlahKategoriPG
                        ? ($batasSoal - $jumlahKategoriPG)
                        : ($batasSoal >= 2 ? 1 : 0);
                } else {
                    $maxEssay = $batasSoal;
                }
                $queryEssay->limit($maxEssay);
            }

            $masterEssay = $queryEssay->get(['id', 'kategori', 'pertanyaan', 'gambar', 'deskripsi_gambar']);
            if(!$essayDiJadwal && $masterEssay->isNotEmpty()){
                SoalEssay::whereIn('id',$masterEssay->pluck('id')->all())
                ->whereNull('peserta_id')
                ->whereNull('jadwal_ujian_id')
                ->update(['jadwal_ujian_id' => $jadwal->id]);
            }
               if ($masterEssay->count() > 1) {
                $masterEssay = $masterEssay->sortBy('id')->values();
                $offsetEssay = $peserta->id % $masterEssay->count();
                $masterEssay = $masterEssay
                    ->slice($offsetEssay)
                    ->concat($masterEssay->slice(0, $offsetEssay))
                    ->values();
            }
        }


        $kuotaPG = $batasSoal > 0 ? max(0, $batasSoal - $masterEssay->count()) : 0;
        $soalTerpilih = collect();

        // Cek sekali di atas supaya selalu terdefinisi di semua kondisi (termasuk saat refresh)
        $soalDiJadwal = Soal::where('used_in_jadwal_id', $jadwal->id)->exists();

        // Ambil soal PG
        if (! empty($soalTersimpan)) {
            $soalsById = Soal::whereIn('id', $soalTersimpan)
                ->get(['id', 'kategori', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'kunci_jawaban', 'gambar', 'deskripsi_gambar'])
                ->keyBy('id');

            $soalTerpilih = collect($soalTersimpan)
                ->map(fn ($id) => $soalsById->get($id))
                ->filter()
                ->values();
        } elseif ($batasSoal === 0 || $kuotaPG > 0) {
            $kategoriAcak = $kategoris->shuffle()->values();
            $poolPerKategori = [];

            foreach ($kategoriAcak as $kat) {
                $querySoal = Soal::whereRaw('TRIM(kategori) = ?', [trim((string) $kat->nama)]);

                if ($soalDiJadwal) {
                    // Jadwal sudah punya soal: HANYA ambil soal milik jadwal ini
                    $querySoal->where('used_in_jadwal_id', $jadwal->id);
                } else {
                    // Jadwal belum punya soal: ambil dari bank soal yang masih kosong
                    $querySoal->whereNull('used_in_jadwal_id');
                }

                $poolPerKategori[$kat->id] = $querySoal
                    ->inRandomOrder()
                    ->get([
                        'id',
                        'kategori',
                        'pertanyaan',
                        'opsi_a',
                        'opsi_b',
                        'opsi_c',
                        'opsi_d',
                        'kunci_jawaban',
                        'gambar',
                        'deskripsi_gambar',
                    ])
                    ->values();
            }

            if ($batasSoal === 0) {
                foreach ($kategoriAcak as $kat) {
                    $soalTerpilih = $soalTerpilih->concat($poolPerKategori[$kat->id]);
                }
            } else {
                while ($soalTerpilih->count() < $kuotaPG) {
                    $adaYangDiambil = false;
                    foreach ($kategoriAcak as $kat) {
                        if ($soalTerpilih->count() >= $kuotaPG) {
                            break;
                        }
                        if ($poolPerKategori[$kat->id]->isNotEmpty()) {
                            $soalTerpilih->push($poolPerKategori[$kat->id]->shift());
                            $adaYangDiambil = true;
                        }
                    }
                    if (! $adaYangDiambil) {
                        break;
                    }
                }
            }

            // Acak/geser urutan secara deterministik per peserta supaya PC 1 & PC 2 pasti beda urutan
            $soalTerpilih = $soalTerpilih->sortBy('id')->values();
            if ($soalTerpilih->count() > 1) {
                $offset = $peserta->id % $soalTerpilih->count();
                $soalTerpilih = $soalTerpilih
                    ->slice($offset)
                    ->concat($soalTerpilih->slice(0, $offset))
                    ->values();
            }
        }

        // Pasang gambar_url di LUAR if/elseif supaya saat refresh pun tetap kebaca
        $soalTerpilih->each(function ($soal) {
            $soal->gambar_url = $soal->gambar
                ? \Illuminate\Support\Facades\Storage::disk('public')->url($soal->gambar)
                : null;
        });

        foreach ($kategoris->shuffle() as $kat) {
            $items = $soalTerpilih
                ->filter(fn ($soal) => trim((string) $soal->kategori) === trim((string) $kat->nama))
                ->values();

            if ($items->isNotEmpty()) {
                $sections[] = [
                    'kategori_id' => $kat->id,
                    'nama_kategori' => $kat->nama,
                    'soals' => $items,
                ];
            }
        }

        $soals = $soalTerpilih->values();

        if ($soals->isEmpty() && $masterEssay->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Soal Ujian Belum Tersedia',
            ], 404);
        }

        $peserta->update([
            'status_login' => 'aktif',
        ]);

        // Kunci soal ke jadwal HANYA jika jadwal sebelumnya memang belum punya soal
        if (! $soalDiJadwal && $soals->isNotEmpty()) {
            Soal::whereIn('id', $soals->pluck('id')->all())
                ->whereNull('used_in_jadwal_id')
                ->update(['used_in_jadwal_id' => $jadwal->id]);
        }

        session([
            'ujian_jadwal_id' => $jadwal->id,
            'ujian_peserta_id' => $peserta->id,
            'ujian_mulai_at' => $hasil->waktu_mulai,
            'ujian_soal_ids' => $soals->pluck('id')->toArray(),
            $sessionSoalKey => $soals->pluck('id')->toArray(),
            $sessionEssayKey => $masterEssay->pluck('id')->toArray(),
        ]);

        $rekamanLama = SoalEssay::where('peserta_id', $peserta->id)
            ->where('jadwal_ujian_id', $jadwal->id)
            ->pluck('jawaban', 'pertanyaan');

        $SoalEssay = $masterEssay->map(function ($item) use ($rekamanLama) {
            return [
                'id' => $item->id,
                'kategori' => $item->kategori,
                'pertanyaan' => $item->pertanyaan,
                'jawaban_lama' => $rekamanLama[$item->pertanyaan] ?? '',
                'gambar' => $item->gambar,
                'gambar_url' => $item->gambar
                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->gambar)
                    : null,
                'deskripsi_gambar' => $item->deskripsi_gambar,
            ];
        });


        // function timer ketika user keluar timer tetap melanjutkan waktunya
        $totalDurasiDetik = ((int) ($jadwal->durasi ?? 60)) *60;
        $detikTerpakai = max(0, (int) \Carbon\Carbon::parse($hasil->waktu_mulai)->diffInSeconds(now(), false));
        $sisaDetikAsli = max(0, $totalDurasiDetik - $detikTerpakai);
        

        return response()->json([
            'success' => true,
            'message' => 'Ujian berhasil dimulai.',
            'jadwal' => [
                'id' => $jadwal->id,
                'tunantra' => (bool) $peserta->tunantra, //jika user tersebut adalah peserta tunanetra maka kondisinya ada true dan menjalankan function khusus tuna netra
                'judul_ujian' => $jadwal->judul_ujian,
                'durasi' => $jadwal->durasi,
                'sisa_detik' => $sisaDetikAsli,
                'jumlah_soal' => $soals->count(),
            ],
            'sections' => $sections,
            'soal_essays' => $SoalEssay,
            'soals' => $soals,
        ]);
    }

    /**
     * Menyimpan jawaban essay otomatis saat peserta mengetik.
     */
    public function simpanessayAuto(Request $request)
    {
        $request->validate([
            'pertanyaan' => ['required', 'string'],
            'kategori' => ['nullable', 'string'],
            'jawaban' => ['nullable', 'string'],
        ]);

        $pesertaID = session('ujian_peserta_id') ?? session('peserta_authen_id');
        $JadwalId = session('ujian_jadwal_id') ?? session('jadwal_ujian_id');

        if (! $pesertaID || ! $JadwalId) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi Tidak di temukan',
            ], 401);
        }

        $mastersoal = SoalEssay::whereNull('peserta_id')
            ->where('pertanyaan',$request->pertanyaan)
            ->first();

        $rekaman = SoalEssay::updateOrCreate(
            [
                'peserta_id' => $pesertaID,
                'jadwal_ujian_id' => $JadwalId,
                'pertanyaan' => $request->pertanyaan,
            ],
            [
                'kategori_id' => $request->kategori_id ?? $mastersoal?->kategori_id,
                'kategori' => $request->kategori ??$mastersoal?->kategori,
                'tingkat_kesulitan' => $mastersoal?->tingkat_kesulitan ?? 'sedang',
                'bobot_poin' => $mastersoal?->bobot_poin?? 10,
                'jawaban' => $request->jawaban ?? '',
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Jawaban esay tersimpan otomatis',
            'data' => $rekaman,
        ]);
    }

    /**
     * Mengirim jawaban dan menghitung nilai peserta.
     */
    public function submitUjian(Request $request)
    {
        $request->validate([
            'jawaban' => ['nullable', 'array'],
        ]);

        $peserta = Peserta::find(session('ujian_peserta_id') ?? session('peserta_authen_id'));
        $jadwal = JadwalUjian::find(session('ujian_jadwal_id') ?? session('jadwal_ujian_id'));

        if (! $peserta || ! $jadwal) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi ujian tidak ditemukan.',
            ], 401);
        }

        $soalIds = session("ujian_soal_ids_{$peserta->id}_{$jadwal->id}") ?: session('ujian_soal_ids', []);

        if (empty($soalIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Data soal ujian tidak ditemukan.',
            ], 404);
        }

        $jawabanPeserta = $request->input('jawaban', []);
        $soals = Soal::whereIn('id', $soalIds)->get();

        $benar = 0;
        $salah = 0;

        foreach ($soals as $soal) {
            $jawab = $jawabanPeserta[$soal->id] ?? null;
            $kunci = $soal->kunci_jawaban;

            if ($this->cekJawaban($jawab, $kunci)) {
                $benar++;
            } else {
                $salah++;
            }
        }

        $totalSoal = $soals->count();

        if ($totalSoal === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Soal ujian tidak tersedia.',
            ], 404);
        }

        $nilai = (int) round(($benar / $totalSoal) * 100);

        $hasil = DB::transaction(function () use (
            $peserta,
            $jadwal,
            $benar,
            $salah,
            $nilai,
        ) {
            $recordHasil = HasilUjian::where('peserta_id', $peserta->id)
                ->where('jadwal_ujian_id', $jadwal->id)
                ->first();

            if (! $recordHasil || $recordHasil->waktu_selesai) {
                abort(403, 'Ujian sudah diselesaikan atau tidak ditemukan.');
            }

            $recordHasil->forceFill([
                'jumlah_benar' => $benar,
                'jumlah_salah' => $salah,
                'nilai' => $nilai,
                'status_seleksi' => 'Selesai',
                'waktu_selesai' => now(),
            ])->save();

            $peserta->update([
                'status_login' => 'nonaktif',
            ]);

            return $recordHasil->fresh();
        });

        session(['hasil_ujian_id' => $hasil->id]);

        session()->forget([
            'ujian_jadwal_id',
            'ujian_peserta_id',
            'ujian_mulai_at',
            'ujian_soal_ids',
            "ujian_soal_ids_{$peserta->id}_{$jadwal->id}",
            "ujian_essay_ids_{$peserta->id}_{$jadwal->id}",
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ujian berhasil diselesaikan.',
            'hasil_ujian' => $hasil,
        ]);
    }

    /**
     * Menampilkan hasil ujian peserta.
     */
    public function hasilUjian()
    {
        $hasilId = session('hasil_ujian_id');

        if (! $hasilId) {
            return redirect()->route('login')
                ->with('error', 'Hasil ujian tidak ditemukan.');
        }

        $hasil = HasilUjian::with(['peserta', 'jadwalUjian'])->find($hasilId);

        if (! $hasil) {
            return redirect()->route('login')
                ->with('error', 'Data hasil ujian tidak ditemukan.');
        }

        return view('exam.hasil',compact('hasil'));

    }

    /**
     * Memeriksa jawaban pilihan ganda.
     */
    private function cekJawaban(mixed $jawab, mixed $kunci): bool
    {
        if (is_null($jawab) || $jawab === '') {
            return false;
        }

        if (is_string($kunci)) {
            $decoded = json_decode($kunci, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $kunci = $decoded;
            } elseif (str_contains($kunci, ',')) {
                $kunci = explode(',', $kunci);
            }
        }

        if (is_array($kunci)) {
            $jawabArr = is_array($jawab) ? $jawab : [$jawab];

            $kunciSorted = collect($kunci)
                ->map(fn ($item) => strtoupper(trim((string) $item)))
                ->filter()
                ->sort()
                ->values()
                ->all();

            $jawabSorted = collect($jawabArr)
                ->map(fn ($item) => strtoupper(trim((string) $item)))
                ->filter()
                ->sort()
                ->values()
                ->all();

            return $kunciSorted === $jawabSorted;
        }

        if (is_array($jawab)) {
            return false;
        }

        return strtoupper(trim((string) $jawab))
            === strtoupper(trim((string) $kunci));
    }


    
    
    public function MulaiTimerTunanetra(Request $request){
        // mencari id peserta berdasarkan session yang aktif sesuai jadwal
        $pesertaID = session('ujian_peserta_id') ?? session('peserta_authen_id');
        $JadwalId  = session('ujian_jadwal_id') ?? session ('jadwal_ujian_id');

        // 
        $hasil =HasilUjian::where('peserta_id', $pesertaID)
        ->where('jadwal_ujian_id', $JadwalId)
        ->whereNull('waktu_selesai')
        ->first();

        if($hasil){
            $hasil->update([
                'waktu_mulai' => now(),
            ]);
        }

        return response()->json(['success' => true]);

    }
}


