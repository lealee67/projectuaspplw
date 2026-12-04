<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\KategoriKompetisiController;
use App\Http\Controllers\JadwalPertandinganController;
use App\Http\Controllers\HasilPertandinganController;
use App\Http\Controllers\TurnamenController;
use App\Http\Controllers\PenetapanJuaraController;
use App\Http\Controllers\VerifikasiPendaftaranController;
use App\Http\Controllers\HomeController;

// halaman utama
Route::get('/', function () {
    return view('guest.home');
});

// login dan regis
Auth::routes();

// dashboard peserta
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/dashboard/peserta', function () {
        return view('peserta.dashboard');
    })->name('peserta.dashboard');
});

// dashboard dan pengelolaan panitia
Route::middleware(['auth', 'role:panitia'])->group(function () {

    Route::get('/dashboard/panitia', function () {
        return view('panitia.dashboard');
    })->name('panitia.dashboard');

    //verifikasi pendaftaran
    Route::prefix('verifikasi-pendaftaran')->name('verifikasi-pendaftaran.')->group(function () {
        Route::get('/', [VerifikasiPendaftaranController::class, 'index'])->name('index');
        Route::get('/{pendaftaran}', [VerifikasiPendaftaranController::class, 'show'])->name('show');
        Route::patch('/{pendaftaran}/status', [VerifikasiPendaftaranController::class, 'updateStatus'])->name('update-status');
    });

    // crud games
    Route::resource('games', GameController::class)->except(['show']);

    // crud kategori kompetisi
    Route::resource('kategori-kompetisi', KategoriKompetisiController::class);

    // crud jadwal pertandingan
    Route::resource('jadwal-pertandingan', JadwalPertandinganController::class)
        ->except(['show']);

    // crud hasil pertandingan
    Route::resource('hasil-pertandingan', HasilPertandinganController::class)
        ->except(['show']);

    // crud turnamen
    Route::resource('turnamen', TurnamenController::class)->except(['show']);

    // penetapan juara
    Route::prefix('penetapan-juara')
        ->name('penetapan-juara.')
        ->group(function () {
            Route::get('/', [PenetapanJuaraController::class, 'index'])->name('index');
            Route::get('/{turnamen}', [PenetapanJuaraController::class, 'show'])->name('show');
            Route::post('/{turnamen}', [PenetapanJuaraController::class, 'store'])->name('store');
            Route::delete('/{turnamen}', [PenetapanJuaraController::class, 'destroy'])->name('destroy');
        });
});

// pendaftaran untuk peserta dan panitia
Route::middleware(['auth', 'role:panitia,peserta'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');

    Route::get('/daftar-turnamen', [TurnamenController::class, 'daftar'])
        ->name('turnamen.daftar');

    Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])
        ->name('pendaftaran.create');

    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])
        ->name('pendaftaran.store');
});

// informasi pertandingan untuk peserta dan panitia
Route::middleware(['auth', 'role:panitia,peserta'])->group(function () {

    Route::get('/jadwal-pertandingan', [JadwalPertandinganController::class, 'index'])
        ->name('jadwal-pertandingan.index');

    Route::get('/hasil-pertandingan', [HasilPertandinganController::class, 'index'])
        ->name('hasil-pertandingan.index');

});

