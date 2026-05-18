<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\ImunisasiController;
use App\Http\Controllers\ArtikelController;

use App\Http\Controllers\Admin\KaderController;
use App\Http\Controllers\Admin\BalitaController as AdminBalitaController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\Admin\LaporanController;

//LANDING
Route::get('/', [LandingController::class, 'index'])->name('landing');

//AUTH DASHBOARD DEFAULT
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

});

// ADMIN

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'admin'])
            ->name('dashboard');

        // KADER
        Route::get('/kader', [KaderController::class, 'index'])->name('kader.index');
        Route::get('/kader/create', [KaderController::class, 'create'])->name('kader.create');
        Route::post('/kader', [KaderController::class, 'store'])->name('kader.store');
        Route::get('/kader/{id}/edit', [KaderController::class, 'edit'])->name('kader.edit');
        Route::put('/kader/{id}', [KaderController::class, 'update'])->name('kader.update');
        Route::delete('/kader/{id}', [KaderController::class, 'destroy'])->name('kader.destroy');

        // BALITA
        Route::resource('balita', AdminBalitaController::class);
        Route::put('/admin/balita/{id}', [AdminBalitaController::class, 'update'])
        ->name('admin.balita.update');

        // LAPORAN (FIXED)
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])
            ->name('laporan.cetak');

    });

// KADER

Route::middleware(['auth', 'role:kader'])
    ->prefix('kader')
    ->name('kader.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'kader'])
            ->name('dashboard');

        Route::resource('jadwal', JadwalController::class);
        
        Route::resource('pemeriksaan', PemeriksaanController::class);
        Route::resource('imunisasi', ImunisasiController::class);

        Route::get('/laporan-bulanan', [JadwalController::class, 'laporanBulanan'])
        ->name('laporan.bulanan');

    });

// ORTU

Route::middleware(['auth', 'role:orangtua'])->group(function () {

    Route::get('/orangtua', [DashboardController::class, 'orangtua'])
        ->name('orangtua.dashboard');

    Route::get('/orangtua/imunisasi', [DashboardController::class, 'imunisasi'])
    ->name('orangtua.imunisasi');

    Route::get('/orangtua/riwayat', [DashboardController::class, 'riwayat'])
    ->name('orangtua.riwayat');

    Route::get('/orangtua/artikel', function () {
        return view('orangtua.artikel');
    })->name('orangtua.artikel');

    Route::get('/orangtua/anak/{id}', [DashboardController::class, 'showAnak'])
    ->name('orangtua.anak.show');

    Route::get('/orangtua/anak', function () {

    $user = auth()->user();
    $balita = $user->balitas()->first();

    if (!$balita) {
        return redirect()->route('orangtua.dashboard')
            ->with('error', 'Belum ada data anak');
    }

    return redirect()->route('orangtua.anak.show', $balita->id);

   })->name('orangtua.anak');

   Route::get('/orangtua/jadwal', function () {
        $jadwals = \App\Models\Jadwal::orderBy('tanggal')->get();
        return view('orangtua.jadwal', compact('jadwals'));
    })->name('orangtua.jadwal');

});

// BALITA GLOBAL AUTH
Route::middleware(['auth'])->group(function () {

    // BALITA UNTUK USER / UMUM
    Route::resource('balita', BalitaController::class);

    Route::get('/balita/export/pdf', [BalitaController::class, 'exportPdf'])
        ->name('balita.pdf');

});

// ARTIKEL

Route::middleware(['auth'])->group(function () {

    Route::resource('artikel', ArtikelController::class);

});

// PROFILE

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// AUTH

require __DIR__.'/auth.php';