<?php

namespace App\Http\Controllers;

use App\Models\JadwalUjian;
use App\Models\Peserta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PesertaController extends Controller
{
    public function showFormlogin()
    {
        $jadwalAktif = JadwalUjian::query()
            ->where('is_active', true)
            ->whereNotNull('kode_akses')
            ->latest('id')
            ->first();

        return view('auth.login', compact('jadwalAktif'));
    }

    public function cekLogin(Request $request)
    {
        $request->validate([
            'email_peserta' => 'required|email',
            'password' => 'required',
        ]);

        $peserta = Peserta::where('email', $request->email_peserta)->first();

        $passwordcocok = $peserta && (
            $request->password === $peserta->password ||
            (
                str_starts_with($peserta->password, '$2y$') &&
                Hash::check($request->password, $peserta->password)
            )
        );

        if (! $passwordcocok) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password yang anda masukan tidak sesuai',
            ], 401);
        }

        if ($peserta->status_login === 'aktif') {
            return response()->json([
                'success' => false,
                'message' => 'Akun Sedang Aktif, harap lapor proktor untuk melakukan request riset token',
            ], 403);
        }

        $peserta->status_login = 'aktif';
        $peserta->save();

        // Bersihkan flag tahap sebelumnya sebelum memulai sesi baru
        session()->forget([
            'peserta_data_lengkap',
            'peserta_siap_ujian',
            'jadwal_ujian_id',
        ]);

        session([
            'peserta_authen_id' => $peserta->id,
        ]);

        return response()->json([
            'success' => true,
            'peserta' => [
                'nip' => $peserta->nip,
                'nama' => $peserta->nama,
                'jabatan' => $peserta->jabatan,
                'unit_kerja' => $peserta->unit_kerja,
                'jenis_kelamin' => $peserta->jenis_kelamin,
            ],
        ]);
    }

    public function cekValidation(Request $request)
    {
        $peserta = Peserta::find(session('peserta_authen_id'));

        if (! $peserta) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login tidak berhasil ditemukan, silahkan coba untuk login ulang',
            ], 401);
        }

        $validated = $request->validate([
            'kode_nip' => ['nullable', 'string', 'max:30'],
            'nama_peserta' => ['nullable', 'string', 'max:50'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'unit_kerja' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
        ]);

        if (! empty($validated['nama_peserta'])) {
            $peserta->nama = $validated['nama_peserta'];
        }

        if (! empty($validated['kode_nip'])) {
            $peserta->nip = $validated['kode_nip'];
        }

        if (! empty($validated['jabatan'])) {
            $peserta->jabatan = $validated['jabatan'];
        }

        if (! empty($validated['unit_kerja'])) {
            $peserta->unit_kerja = $validated['unit_kerja'];
        }

        if (! empty($validated['jenis_kelamin'])) {
            $peserta->jenis_kelamin = $validated['jenis_kelamin'];
        }

        $peserta->save();

        session([
            'peserta_data_lengkap' => true,
        ]);

        return response()->json([
            'success' => true,
            'redirect' => route('ujian.token.form'),
        ]);
    }

    // Bagian request reset token dari user to admin
    public function requestReset(Request $req)
    {
        $req->validate([
            'email_peserta' => 'required|email',
        ]);

        $peserta = Peserta::where('email', $req->email_peserta)->first();

        if (! $peserta) {
            return response()->json([
                'success' => false,
                'message' => 'Data Peserta tidak ditemukan',
            ], 404);
        }

        if ($peserta->status_login !== 'aktif') {
            return response()->json([
                'success' => false,
                'message' => 'Akun sedang dalam tidak Aktif',
            ], 422);
        }

        $peserta->minta_reset_login = true;
        $peserta->reset_diminta_at = now();
        $peserta->save();

        return response()->json([
            'success' => true,
            'message' => 'permintaan token berhasil dikirim ke proktor',
        ]);
    }

    // Cek token buat ambil kode_akses aktif dari batas waktu exp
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

    // Untuk kartu ujian
    public function cetakKartuUjian($id)
    {
        $peserta = Peserta::findOrFail($id);

        $pdf = Pdf::loadView('pdf.tanda-bukti-ujian', compact('peserta'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Kartu-Peserta-' . ($peserta->nip ?? $peserta->id) . '.pdf');
    }
}