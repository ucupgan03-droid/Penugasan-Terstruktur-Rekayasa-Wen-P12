<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Tambahkan baris ini untuk halaman AJAX Mahasiswa
Route::get('/mahasiswa-ajax', function () {
    return view('mahasiswa_ajax');
});