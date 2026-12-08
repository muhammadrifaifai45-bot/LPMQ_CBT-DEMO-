<?php

namespace App\Http\Controllers;

use App\Models\JadwalUjian;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PesertaController extends Controller
{
    public function showFormlogin(){
        $jadwalAktif = JadwalUjian::query()
        ->where('is_active',true)
        ->whereNotNull('kode_akses')
        ->latest('id')
        ->first();
        return view('auth.login', compact('jadwalAktif'));
    }

    public function cekLogin(Request $request){
        $request->validate([
            'email_peserta' => 'required|email',
            'password'=> 'required',
        ]);

        //peserta berdasarkan email
        $peserta = Peserta::where('email', $request->email_peserta)->first();

        //mengecek password cocok revision (7 desember semalem)
        $passwordcocok = $peserta && (
           $request->password === $peserta->password || (str_starts_with($peserta->password, '$2y$') && Hash::check($request->password, $peserta->password))
        );

        if(!$passwordcocok){
            return response()->json([
                'success' => false,
                'message' => 'Email atau password yang anda masukan tidak sesuai'
            ], 401);
        }

        if($peserta->status_login === 'aktif'){
            return response()->json([
                'success' => false,
                'message' => 'Akun Sedang Aktif, harap lapor proktor untuk melakukan request riset token '
            ], 403);
        } 

        $peserta->status_login = 'aktif';
        $peserta->save();

        //agar di slide 2 form login terpanggil
        session(['peserta_authen_id' => $peserta->id]);

        return response()->json([
            'success' => true,
            'peserta' => [
                'nik' => $peserta->NIK,
                'nama' => $peserta->nama,
                'posisi' => $peserta->posisi,
                'tanggal_lahir' => $peserta->tanggal_lahir,
                'jenis_kelamin' => $peserta->jenis_kelamin,
            ]
            ]);


    }


    public function cekValidation(Request $request){
        // $request->validate([
        //     'konfirmasi_token' => 'required|string|max:10'
            
        // ]);

        $peserta = Peserta::find(session('peserta_authen_id'));
        

        if(!$peserta){
            return response()->json([
                'success' => false,
                'message' => 'Sesi login tidak berhasil di temukan, silahkan coba untuk login ulang'
            ], 401);
        }

        $kodeInput = strtoupper(trim($request->konfirmasi_token));
        $jadwal = JadwalUjian::where('kode_akses', $kodeInput)->first();

        if(! $jadwal || ! $jadwal->is_active){
            return response()->json([
                'success' => false,
                'message' => 'Token Ujian tidak valid atau jadwal belum aktif.',
            ], 422);
        }

        if(! $jadwal->kode_akses_expired_at || now()->greaterThanOrEqualTo($jadwal->kode_akses_expired_at)){
            return response()->json([
                'success' => false,
                'message' => 'Token Ujian sudah expired (bataa 10 menit). Minta token terbaru ke proktor.',
            ],410);
        }

        
      if ($request->filled('nama')) {
            $peserta->nama = $request->nama;
        }
        if ($request->filled('NIK')) {
            $peserta->NIK = $request->NIK;
        }
        if ($request->filled('posisi')) {
            $peserta->posisi = $request->posisi;
        }
        if ($request->filled('tanggal_lahir')) {
            $peserta->tanggal_lahir = $request->tanggal_lahir;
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
            'redirect' => route('ujian.index')
        ]);


    }
}
