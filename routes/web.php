<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\KategoriKompetisiController;
use App\Http\Controllers\JadwalPertandinganController;
use App\Http\Controllers\HasilPertandinganController;
use App\Http\Controllers\GuestInfoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PenetapanJuaraController;
use App\Http\Controllers\TurnamenController;
use App\Http\Controllers\VerifikasiPendaftaranController;
use App\Http\Controllers\KompetisiController;
use App\Http\Controllers\LaporanController;

// halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// guest games and tournaments info
Route::get('/info/games', [GuestInfoController::class, 'games'])
->name('guest.games');

Route::get('/info/turnamen', [GuestInfoController::class, 'turnamen'])
->name('guest.turnamen');

// guest jadwal dan hasil pertandingan
Route::get('/info/jadwal-pertandingan', [JadwalPertandinganController::class, 'guestIndex'])
    ->name('guest.jadwal');

Route::get('/info/hasil-pertandingan', [HasilPertandinganController::class, 'guestIndex'])
    ->name('guest.hasil');

//login dan regis
Auth::routes();

//dashboard peserta
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/dashboard/peserta', function () {
        return view('peserta.dashboard');
    })->name('peserta.dashboard');
    Route::get('/pendaftaran/{pendaftaran}/pembayaran', [PembayaranController::class, 'create'])
    ->name('pembayaran.create');
    Route::post('/pendaftaran/{pendaftaran}/pembayaran', [PembayaranController::class, 'store'])
    ->name('pembayaran.store');
    Route::get('/peserta/games', [GameController::class, 'pesertaIndex'])->name('peserta.games.index');
    Route::get('/peserta/kategori-kompetisi', [KategoriKompetisiController::class, 'pesertaIndex'])->name('peserta.kategori.index');
    Route::get('/peserta/jadwal-pertandingan', [JadwalPertandinganController::class, 'pesertaIndex'])
        ->name('peserta.jadwal.index');
    Route::get('/peserta/hasil-pertandingan', [HasilPertandinganController::class, 'pesertaIndex'])
        ->name('peserta.hasil.index');
    Route::get('/peserta/penetapan-juara', [PenetapanJuaraController::class, 'pesertaIndex'])
        ->name('peserta.penetapan-juara.index');
    Route::get('/peserta/penetapan-juara/{turnamen}', [PenetapanJuaraController::class, 'pesertaShow'])
        ->name('peserta.penetapan-juara.show');
    Route::get('/peserta/laporan', [LaporanController::class, 'pesertaIndex'])
    ->name('peserta.laporan.index');
});

// dashboard dan pengelolaan panitia
Route::middleware(['auth', 'role:panitia'])->group(function () {

    Route::get('/dashboard/panitia', function () {
        return view('panitia.dashboard');
    })->name('panitia.dashboard');

    // verifikasi pendaftaran
    Route::prefix('verifikasi-pendaftaran')
        ->name('verifikasi-pendaftaran.')
        ->group(function () {
            Route::get('/', [VerifikasiPendaftaranController::class, 'index'])->name('index');
            Route::get('/{pendaftaran}', [VerifikasiPendaftaranController::class, 'show'])->name('show');
            Route::patch('/{pendaftaran}/status', [VerifikasiPendaftaranController::class, 'updateStatus'])->name('update-status');
        });

    // crud games
    Route::resource('games', GameController::class)->except(['show']);

    // crud kategori kompetisi
    Route::resource('kategori-kompetisi', KategoriKompetisiController::class);

    // crud jadwal pertandingan
    // index dipisah supaya bisa diakses peserta dan panitia
    Route::post('/jadwal-pertandingan/{turnamen}/generate', [JadwalPertandinganController::class, 'generate'])
    ->name('jadwal-pertandingan.generate');

    Route::delete('/jadwal-pertandingan/{turnamen}/reset', [JadwalPertandinganController::class, 'reset'])
    ->name('jadwal-pertandingan.reset');

    Route::resource('jadwal-pertandingan', JadwalPertandinganController::class)
        ->except(['show', 'index']);

    // crud hasil pertandingan
    Route::resource('hasil-pertandingan', HasilPertandinganController::class)
        ->except(['show', 'index']);

    // crud turnamen
    Route::resource('turnamen', TurnamenController::class)
        ->except(['show'])
        ->parameters(['turnamen' => 'turnamen']);

    // penetapan juara
    Route::prefix('penetapan-juara')->name('penetapan-juara.')->group(function () {
        Route::get('/', [PenetapanJuaraController::class, 'index'])->name('index');
        Route::get('/{turnamen}', [PenetapanJuaraController::class, 'show'])->name('show');
        Route::post('/{turnamen}', [PenetapanJuaraController::class, 'store'])->name('store');
        Route::delete('/{turnamen}', [PenetapanJuaraController::class, 'destroy'])->name('destroy');
    });

    // laporan rekapitulasi
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// pendaftaran untuk peserta dan panitia
Route::middleware(['auth', 'role:panitia,peserta'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])
        ->name('home.index');

    Route::get('/daftar-turnamen', [TurnamenController::class, 'daftar'])
        ->name('turnamen.daftar');

    Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])
        ->name('pendaftaran.create');

    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])
        ->name('pendaftaran.store');

    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])
        ->name('pendaftaran.index');

    // informasi pertandingan untuk peserta dan panitia
    Route::get('/jadwal-pertandingan', [JadwalPertandinganController::class, 'index'])
        ->name('jadwal-pertandingan.index');

    Route::get('/hasil-pertandingan', [HasilPertandinganController::class, 'index'])
        ->name('hasil-pertandingan.index');
});

// informasi kompetisi
Route::middleware('auth')
    ->prefix('kompetisi')
    ->name('kompetisi.')
    ->group(function () {
        Route::get('/', [KompetisiController::class, 'index'])->name('index');
        Route::get('/{turnamen}', [KompetisiController::class, 'show'])->name('show');
    });
