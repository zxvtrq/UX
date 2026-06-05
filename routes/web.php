<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Halaman utama (Home)
Route::get('/', function () {
    return view('home');
});

// Halaman Detail Film (dengan parameter id film)
Route::get('/detail/{id}', function ($id) {
    return view('detail', ['id' => $id]);
});

// Halaman Pilih Bioskop (dengan parameter id film dan jadwal)
Route::get('/bioskop/{id}', function ($id) {
    return view('bioskop', ['id' => $id]);
});

// Halaman Pilih Kursi (dengan parameter film, bioskop, jam)
Route::get('/kursi/{filmId}/{bioskop}/{jam}', function ($filmId, $bioskop, $jam) {
    return view('kursi', [
        'filmId' => $filmId,
        'bioskop' => $bioskop,
        'jam' => $jam
    ]);
});

// Halaman Pembayaran
Route::post('/pembayaran', function () {
    return view('pembayaran');
});

// Halaman E-Ticket
Route::get('/ticket', function () {
    return view('ticket');
});

// Halaman Profil
Route::get('/profile', function () {
    return view('profile');
});

// Route tambahan untuk memproses pemilihan kursi (GET untuk simulasi)
Route::get('/pembayaran-simulasi', function () {
    return view('pembayaran');
});
