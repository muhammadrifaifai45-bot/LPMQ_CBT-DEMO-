<?php

namespace App\Http\Controllers;

use App\Models\JadwalUjian;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JadwalUjianController extends Controller
{
    // Rayshard
    public function verifikasiKodeAkses(Request $request){
        $request->validate([
            'kode_akses' => ['required','string','max:6']
        ]);

        $pesertaId = session('peserta_authen_id');
        $peserta = $pesertaId ? Peserta::find($pesertaId) : null;

        if(! $peserta){
            return response()->json([
                'success' => false,
                'message' => 'Sesi Login Peserta tidak ditemukan. Silahkan Login Ulang.',
            ],401);
        }

        $kodeInput = strtoupper(trim($request->kode_akses));
        $jadwal = JadwalUjian::where('kode_akses', $kodeInput)->first();

        if(! $jadwal){
            return response()->json([
                'success' => false,
                'message' => 'Kode Akses Ujian tidak ditemukan',
            ],404);
        }

        if(! $jadwal->is_active){
            return response()->json([
                'success' => false,
                'message' => 'Jadwal Ujian Belum diaktifkan',
            ],403);
        }

        // Expired Kode Akses dalam 10 menit

        if(! $jadwal->kode_akses_expired_at || now()->greaterThanOrEqualTo($jadwal->kode_akses_expired_at)){
            return response()->json([
                'success' => false,
                'message' => 'Kode Akses Sudah Expired (batas sampai 10 menit). Minta Kode Kepada Proktor',
            ],403);
        }

        // Menyimpan jadwal aktif di session pengerjaan
        session([
            'jadwal_ujian_id' => $jadwal->id,
            'peserta_id' => $peserta->id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'kode Akses Valid',
            'jadwal' => [
                'id' => $jadwal->id,
                'judul_ujian' => $jadwal->judul_ujian,
                'durasi' => $jadwal->durasi,
                'jumlah_soal' => $jadwal->jumlah_soal,
            ],
        ]);
    }

    // Generate Kode Akses baru and expired 10 minutessss (can say help to proctor)

    public function generateKodeBaru(JadwalUjian $jadwalUjian){
        do {
            $kodeBaru = strtoupper(Str::random(6));
        }while (JadwalUjian::where('kode_akses',$kodeBaru)->exists());

        $jadwalUjian->update([
            'kode_akses' => $kodeBaru,
            'kode_akses_expired_at' => now()->addMinutes(10),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kode Akses Berhasil dibuat dan aktif dalam 10 menit',
            'kode_akses' => $jadwalUjian->kode_akses,
            'kode_akses_expired_at' => $jadwalUjian->kode_akses_expired_at,
        ]);
    }
}
