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

        session([
            'peserta_authen_id' => $peserta->id,
        ]);

      return response()->json([
            'success' => true,
            'peserta' => [
                'nip' => $peserta->nip ?? $peserta->NIP,
                'nama' => $peserta->nama,
                'jabatan' => $peserta->jabatan ?? $peserta->jabatan,
                'unit_kerja' => $peserta->unit_kerja,
                'tanggal_lahir' => $peserta->tanggal_lahir,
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

       // Simpan data yang diisi peserta
        if ($request->filled('nama_peserta')) {
            $peserta->nama = $request->nama_peserta;
        }
        if ($request->filled('kode_nip')) {
            $peserta->nip = $request->kode_nip;
        }

        if ($request->filled('jabatan')) {
            $peserta->jabatan = $request->jabatan;
        }
        
        if ($request->filled('unit_kerja')) {
            $peserta->unit_kerja = $request->unit_kerja;
        }

        if ($request->filled('jenis_kelamin')) {
            $peserta->jenis_kelamin = $request->jenis_kelamin;
        }

        $peserta->save();

        session([
            'peserta_siap_ujian' => true,
            'jadwal_ujian_id' => $jadwal->id,
        ]);

        return response()->json([
            'success' => true,
            'redirect' => route('ujian.index'),
        ]);
    }

    // Bagian request reset token dari user to admin

    public function requestReset(Request $req)
    {
        $req->validate([
            'email_peserta' => 'required|email'
        ]);

        $peserta = Peserta::where('email', $req->email_peserta)->first();

        if(! $peserta){
            return response()->json([
                'success' => false,
                'message' => 'Data Peserta tidak ditemukan'
            ],404);
        }

        if($peserta->status_login !== 'aktif'){
            return response()->json([
                'success' => false,
                'message' => 'Akun sedang dalam tidak Aktif'
            ],422);
        }
        $peserta->minta_reset_login = true;
        $peserta->reset_diminta_at = now();
        $peserta->save();

        return response()->json([
            'success' => true,
            'message' => 'permintaan token berhasil dikirim ke proktor'
        ]);
    }

    // Cek token buat ambil kode_akses aktif dari bataas waktu exp

    public function cekTokenTerbaru(){
        $jadwalAktif = JadwalUjian::query()
        ->where('is_active',true)
        ->whereNotNull('kode_akses')
        ->latest('id')
        ->first();

        if(! $jadwalAktif){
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


    // untuk kartu ujian
    public function cetakKartuUjian($id){
        $peserta = Peserta::findOrFail($id);

        // untuk mengatur ukuran berdasarkan file blade tadi
        $pdf = Pdf::loadView('pdf.tanda-bukti-ujian', compact('peserta'))
            ->setPaper('a4','portrait');

        return $pdf->stream('Kartu-Peserta-'. ($peserta->NIP ?? $peserta->id) . '.pdf');
    }
}

