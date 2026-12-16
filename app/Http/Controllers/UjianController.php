<?php

namespace App\Http\Controllers;

use App\Models\HasilUjian;
use App\Models\JadwalUjian;
use App\Models\Kategori;
use App\Models\Peserta;
use App\Models\Soal;
use App\Models\SoalEssay;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UjianController extends Controller
{
    //Nabila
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
        
        $kategoris = Kategori::orderBy('id')->get();
        $sections = [];
        $semuaSoalTerurut = collect();
        $soalTersimpan = session('ujian_soal_ids', []);
        $batasSoal = (int) $jadwal->jumlah_soal;

        if(! empty($soalTersimpan)){
           $soalsById = Soal::whereIn('id', $soalTersimpan)
              ->get(['id', 'kategori', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'kunci_jawaban'])
              ->keyBy('id');
              
            foreach ($kategoris as $kat){
                $items = collect($soalTersimpan)
                ->map(fn ($id) => $soalsById->get($id))
                ->filter(fn($soal) => $soal && trim((string) $soal->kategori) === trim((string) $kat->nama))
                ->values();

            if($items->isNotEmpty()){
                $sections[] = [
                    'kategori_id' => $kat->id,
                    'nama_kategori' => $kat->nama,
                    'soals' => $items,
                ];
                $semuaSoalTerurut = $semuaSoalTerurut->concat($items);
            }
            }
        }else{
            $querySoal = Soal::whereIn('kategori', $kategoris->pluck('nama'))
                ->inRandomOrder();

            if ($batasSoal > 0){
                $querySoal->limit($batasSoal);
            }   

            $soalTerpilih = $querySoal->get([
                'id', 'kategori', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'kunci_jawaban'
            ]);
                
            foreach ($kategoris as $kat){
                $items = $soalTerpilih
                ->filter(fn ($soal) => trim((string) $soal->kategori) === trim((string) $kat->nama))
                ->values();     
                 if ($items->isNotEmpty()) {
                    $sections[] = [
                        'kategori_id' => $kat->id,
                        'nama_kategori' => $kat->nama,
                        'soals' => $items,
                    ];
                    $semuaSoalTerurut = $semuaSoalTerurut->concat($items);
                }
            }
         }
            $soals = $semuaSoalTerurut->values();

        if($soals->isEmpty()){
            return response()->json([
                'success' => false,
                'message' => 'Soal Ujian Belum Tersedia'
            ],404);
        }

        $peserta->update([
            'status_login' => 'aktif',
        ]);

        session([
            'ujian_jadwal_id' => $jadwal->id,
            'ujian_peserta_id' => $peserta->id,
            'ujian_mulai_at' => $hasil->waktu_mulai,
            'ujian_soal_ids' => $soals->pluck('id')->toArray(),
        ]);


         // Tambahan function baru untuk menacari soal esaay berdasarakan wherenull nerdasarkan admin yang buat
        $queryEssay = SoalEssay::whereNull('peserta_id');
        if(! empty($jadwal->kategori_soal) && SoalEssay::whereNull('peserta_id')->where('kategori', $jadwal->kategori_soal)->exists()){
            $queryEssay->where('kategori', $jadwal->kategori_soal);
        }
        $masterEssay = $queryEssay->get(['id', 'kategori', 'pertanyaan']);

        $rekamanLama = SoalEssay::where('peserta_id', $peserta->id)
        ->where('jadwal_ujian_id', $jadwal->id)->pluck('jawaban','pertanyaan');

        // menyatukan jawaban serta pertanyaan master = admin agar tersimpan
        $SoalEssay = $masterEssay->map(function ($item) use ($rekamanLama){
            return[
                'id' => $item->id,
                'kategori' => $item->kategori,
                'pertanyaan' => $item->pertanyaan,
                'jawaban_lama' => $rekamanLama[$item->pertanyaan] ?? '',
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

    // function untuk menyimpan essay otomatis jika user keluar jawaban nya tetep tersimpen
    Public function simpanessayAuto(Request $request){
        $request->validate([
            'pertanyaan' => ['required', 'string'],
            'kategori' => ['nullable','string'],
            'jawaban' => ['nullable', 'string'],
        ]);

        $pesertaID = session('ujian_peserta_id') ?? session('peserta_authen_id');
        $JadwalId = session('ujian_jadwal_id') ?? session('jadwal_ujian_id');

        if(!$pesertaID || !$JadwalId){
            return response()->json([
                'success' => false,
                'message' => 'Sesi Tidak di temukan'
            ], 401);
        }
        

        $rekaman = SoalEssay::updateOrCreate([
            'peserta_id' => $pesertaID,
            'jadwal_ujian_id' => $JadwalId,
            'pertanyaan' => $request->pertanyaan
        ],

        [
            'kategori' => $request->kategori,
            'jawaban' => $request->jawaban,
        ]
        
        );

        // jika data berhasil tersimpan maka mengambil paramether rekaman 

        return response()->json([
            'success' => true,
            'message' => 'Jawaban esay tersimpan otomatis',
            'data' => $rekaman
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

        $peserta = Peserta::find(session('ujian_peserta_id'));
        $jadwal = JadwalUjian::find(session('ujian_jadwal_id'));

        if (! $peserta || ! $jadwal) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi ujian tidak ditemukan.',
            ], 401);
        }

        $soalIds = session('ujian_soal_ids', []);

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
        $lulus = $nilai >= (float) $jadwal->passing_grade;

        $hasil = DB::transaction(function () use (
            $peserta,
            $jadwal,
            $benar,
            $salah,
            $nilai,
            $lulus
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
                'status_seleksi' => $lulus ? 'Lulus' : 'Tidak Lulus',
                'waktu_selesai' => now(),
            ])->save();

            $peserta->update([
                'status_login' => 'nonaktif',
            ]);

            return $recordHasil->fresh();
        });

        // Simpan ID hasil agar bisa ditampilkan di halaman hasil.
        session(['hasil_ujian_id' => $hasil->id]);

        session()->forget([
            'ujian_jadwal_id',
            'ujian_peserta_id',
            'ujian_mulai_at',
            'ujian_soal_ids',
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

        return view('exam.hasil', compact('hasil'));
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
}