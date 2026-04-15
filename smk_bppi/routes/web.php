<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController2;

Route::get('/', function () {
    return view('landingpage');
});

Route::resource('siswa', SiswaController2::class);
