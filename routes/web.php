
<?php

use App\Http\Controllers\PesertaController;
use App\Http\Controllers\UjianController;
use App\Http\Controllers\HasilUjianController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Login dan validasi peserta
Route::post('/simpanvalidasi', [PesertaController::class, 'cekValidation'])
    ->name('peserta.simpanvalidasi');

Route::post('/cek-login', [PesertaController::class, 'cekLogin'])
    ->name('peserta.cek-login');

Route::get('/login', [PesertaController::class, 'showFormlogin'])
    ->name('login');

Route::post('/peserta/request-reset', [PesertaController::class, 'requestReset'])
    ->name('peserta.request-reset');

Route::post('/peserta/token-terbaru', [PesertaController::class, 'cekTokenTerbaru'])
    ->name('peserta.token-terbaru');

    Route::get('admin/peserta/{id}/cetakKartu',[PesertaController::class,'cetakKartuUjian'])->name('peserta.cetak-kartu');
Route::middleware(['peserta.auth'])->group(function () {

    Route::get('/hasil-ujian', function () {
        $hasil = session('hasil_ujian');
        return view('exam.hasil', compact('hasil'));
    })->name('ujian.hasil');
    // Halaman ujian
    Route::get('/ujian', function () {
        return view('exam.index');
    })->name('ujian.index');

    // Proses ujian
    Route::post('/ujian/mulai', [UjianController::class, 'mulaiUjian'])
        ->name('ujian.mulai');

    Route::post('/ujian/simpan-essay',[UjianController::class, 'simpanEssayAuto'])
        ->name('ujian.simpan-essay');
    Route::post('/ujian/submit', [UjianController::class, 'submitUjian'])
        ->name('ujian.submit');

    // Penyimpanan hasil ujian
    Route::post('/ujian/simpan-hasil', [HasilUjianController::class, 'store'])
        ->name('ujian.simpan-hasil');
    // route untuk memangil function timer khusus Tunanetra
    Route::post('/ujian/mulai-timer-tunanetra',[UjianController::class, 'MulaiTimerTunanetra'])
        ->name('ujian.timer.tunanetra');
    //hasil ujian
    Route::get('/hasil-ujian', [UjianController::class, 'hasilUjian'])
        ->name('ujian.hasil');
    // Halaman sukses ujian 
    Route::get('/succes', function () {
        return view('exam.popupsucces');
    })->name('ujian.succes');

});
