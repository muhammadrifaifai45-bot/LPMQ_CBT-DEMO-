<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function(){
    return view('auth.login');
})->name('login');

Route::get('/ujian', function () {
    return view('exam.index');
})->name('ujian.index');



