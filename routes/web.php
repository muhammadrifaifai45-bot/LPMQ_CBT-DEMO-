<?php

use App\Http\Controllers\PesertaController;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


//validation pw dan email
Route::post('/simpanvalidasi', [PesertaController::class, 'cekValidation'])->name('peserta.simpanvalidasi');

Route::post('/cek-login', [PesertaController::class, 'ceklogin'])->name('peserta.cek-login');

Route::get('/login', [PesertaController::class, 'showFormlogin'])->name('login');

Route::get('/succes', function(){
    return view('exam.popupsucces');
})->name('ujian.succes');

Route::get('/ujian', function () {
    return view('exam.index');
})->name('ujian.index');

Route::post('/ujian/simpan-hasil', [HasilUjianController::class, 'store'])->name('ujian.simpan-hasil');

