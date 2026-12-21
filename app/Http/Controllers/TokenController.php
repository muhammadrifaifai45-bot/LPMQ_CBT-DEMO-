<?php

namespace App\Http\Controllers;

use App\Models\JadwalUjian;
use App\Models\Peserta;
use Illuminate\Http\Request;

class TokenController extends Controller
{
   public function showFormToken()
    {
        if (! session('peserta_authen_id')) {
            return redirect()->route('login');
        }

        if (! session('peserta_data_lengkap')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login dan lengkapi data peserta terlebih dahulu.');
        }

        $jadwalAktif = JadwalUjian::query()
            ->where('is_active', true)
            ->whereNotNull('kode_akses')
            ->latest('id')
            ->first();

      return view('exam.token', compact('jadwalAktif'));
    }

    public function verifikasiToken(Request $request)
    {
        $peserta = Peserta::find(session('peserta_authen_id'));

        if (! $peserta) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login tidak berhasil ditemukan, silakan login ulang.',
            ], 401);
        }

        if (! session('peserta_data_lengkap')) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan lengkapi data peserta terlebih dahulu.',
            ], 422);
        }

        $request->validate([
            'konfirmasi_token' => ['required', 'string'],
        ]);

        $kodeInput = strtoupper(trim($request->konfirmasi_token));
        $jadwal = JadwalUjian::where('kode_akses', $kodeInput)->first();

        if (! $jadwal || ! $jadwal->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Token Ujian tidak valid atau jadwal belum aktif.',
            ], 422);
        }

        if (
            ! $jadwal->kode_akses_expired_at ||
            now()->greaterThanOrEqualTo($jadwal->kode_akses_expired_at)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Token Ujian sudah expired (batas 10 menit). Minta token terbaru ke proktor.',
            ], 410);
        }

        session([
            'peserta_siap_ujian' => true,
            'jadwal_ujian_id' => $jadwal->id,
        ]);

        return response()->json([
            'success' => true,
            'redirect' => route('ujian.index'),
        ]);
    }

    public function cekTokenTerbaru()
    {
        $jadwalAktif = JadwalUjian::query()
            ->where('is_active', true)
            ->whereNotNull('kode_akses')
            ->latest('id')
            ->first();

        if (! $jadwalAktif) {
            return response()->json([
                'success' => false,
                'kode_akses' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'kode_akses' => $jadwalAktif->kode_akses,
            'expired_at' => optional($jadwalAktif->kode_akses_expired_at)->toIso8601String(),
        ]);
    }
}