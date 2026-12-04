<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PenetapanJuaraController;
use App\Http\Controllers\TurnamenController;
use App\Http\Controllers\KompetisiController;
use App\Http\Controllers\VerifikasiPendaftaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\JadwalPertandinganController;
use App\Http\Controllers\HasilPertandinganController;

Route::get('/', function () {
    return view('welcome');
});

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

    // crud games
    Route::resource('games', GameController::class)->except(['show']);

    // crud kategori kompetisi
    Route::resource('kategori-kompetisi', 'App\\Http\\Controllers\\KategoriKompetisiController');

    // crud jadwal pertandingan
    Route::resource('jadwal-pertandingan', JadwalPertandinganController::class);

    // crud hasil pertandingan
    Route::resource('hasil-pertandingan', HasilPertandinganController::class);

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

    // verifikasi pendaftaran
    Route::prefix('verifikasi-pendaftaran')->name('verifikasi-pendaftaran.')->group(function () {
    Route::get('/', [VerifikasiPendaftaranController::class, 'index'])->name('index');
    Route::get('/{pendaftaran}', [VerifikasiPendaftaranController::class, 'show'])->name('show');
    Route::patch('/{pendaftaran}/status', [VerifikasiPendaftaranController::class, 'updateStatus'])->name('update-status');
        });

    // laporan rekapitulasi
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// pendaftaran untuk peserta dan panitia
Route::middleware(['auth', 'role:panitia,peserta'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
        ->name('home');

    // pendaftaran
    Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])
        ->name('pendaftaran.create');

    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])
        ->name('pendaftaran.store');

    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])
    ->name('pendaftaran.index');
});


// crud games khusus panitia
Route::middleware(['auth', 'role:panitia'])->group(function () {
    Route::resource('games', GameController::class)->except(['show']);
});

Route::middleware(['auth', 'role:panitia'])
    ->prefix('penetapan-juara')
    ->name('penetapan-juara.')
    ->group(function () {
        Route::get('/', [PenetapanJuaraController::class, 'index'])->name('index');
        Route::get('/{turnamen}', [PenetapanJuaraController::class, 'show'])->name('show');
        Route::post('/{turnamen}', [PenetapanJuaraController::class, 'store'])->name('store');
        Route::delete('/{turnamen}', [PenetapanJuaraController::class, 'destroy'])->name('destroy');
        Route::resource('turnamen', TurnamenController::class)
        ->except(['show'])
        // Paksa nama parameter agar route model binding tidak salah tebak
        ->parameters(['turnamen' => 'turnamen']);
    });

Route::middleware(['auth', 'role:panitia'])->group(function () {
    Route::resource('turnamen', TurnamenController::class)
        ->except(['show'])
        // Paksa nama parameter agar route model binding tidak salah tebak
        ->parameters(['turnamen' => 'turnamen']);
});

Route::middleware('auth')
    ->prefix('kompetisi')
    ->name('kompetisi.')
    ->group(function () {
        Route::get('/', [KompetisiController::class, 'index'])->name('index');
        Route::get('/{turnamen}', [KompetisiController::class, 'show'])->name('show');
    });
