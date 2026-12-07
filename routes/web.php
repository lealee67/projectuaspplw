<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\KategoriKompetisiController;
use App\Http\Controllers\JadwalPertandinganController;
use App\Http\Controllers\HasilPertandinganController;
use App\Http\Controllers\GuestInfoController;

Route::get('/', function () {
    return view('guest.home');
});

Route::get('/info/games', [GuestInfoController::class, 'games'])
->name('guest.games');

Route::get('/info/turnamen', [GuestInfoController::class, 'turnamen'])
->name('guest.turnamen');

Auth::routes();

//dashboard peserta
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/dashboard/peserta', function () {
        return view('peserta.dashboard');
    })->name('peserta.dashboard');
});

//dahsboard panitia
Route::middleware(['auth', 'role:panitia'])->group(function () {
    Route::get('/dashboard/panitia', function () {
        return view('panitia.dashboard');
    })->name('panitia.dashboard');


Route::resource('kategori-kompetisi', KategoriKompetisiController::class);

Route::resource('jadwal-pertandingan', JadwalPertandinganController::class);

Route::resource('hasil-pertandingan', HasilPertandinganController::class);
});
