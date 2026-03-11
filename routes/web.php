<?php

use Illuminate\Support\Facades\Route;

// Halaman Utama (Dashboard)
Route::get('/', function () {
    return view('user.dashboard-user');
});

Route::get('/dashboard', function () {
    return view('user.dashboard-user');
});

// Halaman Katalog
Route::get('/katalog', function () {
    return view('user.katalog-buku');
});

// PERBAIKAN: Ubah '/' menjadi '/denda'
Route::get('/denda', function () {
    return view('user.denda');
});