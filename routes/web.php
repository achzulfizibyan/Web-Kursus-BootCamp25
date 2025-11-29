<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Master\KursusController;
use App\Http\Controllers\Master\PesertaController;
use App\Http\Controllers\Master\InstrukturController;
use App\Http\Controllers\Master\PesertaKursusController;

// ---------------------------
// PUBLIC ROUTES
// ---------------------------
Route::get('/', function () {
    return view('welcome');
});

// Login & Logout
Route::get('/login', [LoginController::class, 'loginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ---------------------------
// ADMIN PROTECTED ROUTES
// ---------------------------
Route::middleware(['auth'])->group(function () {

    // Admin Dashboard
    Route::get('/admin-dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/data-dashboard', [DashboardController::class, 'data'])->name('dashboard.data');

    Route::get('/kursus-view', function () {
    return view('administrator.kursus.index');
})->name('kursus.view');

    Route::get('/kursus-data', [KursusController::class, 'getKursus'])->name('kursus.data');


    // MASTER GROUP
    Route::prefix('master')->name('master.')->group(function () {

        // ---------------------------------
        // INSTRUKTUR (Hanya admin)
        // ---------------------------------
        Route::prefix('instruktur')->name('instruktur.')->middleware(['role:admin'])->group(function () {

                Route::get('/', [InstrukturController::class, 'index'])->name('index');
                Route::get('/create', [InstrukturController::class, 'create'])->name('create');
                Route::post('/store', [InstrukturController::class, 'store'])->name('store');
                Route::get('/{id}/edit', [InstrukturController::class, 'edit'])->name('edit');
                Route::put('/{id}', [InstrukturController::class, 'update'])->name('update');
                Route::delete('/{id}', [InstrukturController::class, 'destroy'])->name('destroy');
            });

        // ---------------------------------
        // KURSUS
        // ---------------------------------
        Route::prefix('kursus')->name('kursus.')->group(function () {
            Route::get('/', [KursusController::class, 'index'])->name('index');
            Route::get('/create', [KursusController::class, 'create'])->name('create');
            Route::post('/store', [KursusController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [KursusController::class, 'edit'])->name('edit');
            Route::put('/{id}', [KursusController::class, 'update'])->name('update');
            Route::delete('/{id}', [KursusController::class, 'destroy'])->name('destroy');
        });

        // ---------------------------------
        // PESERTA
        // ---------------------------------
        Route::prefix('peserta')->name('peserta.')->group(function () {
            Route::get('/', [PesertaController::class, 'index'])->name('index');
            Route::get('/create', [PesertaController::class, 'create'])->name('create');
            Route::post('/store', [PesertaController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PesertaController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PesertaController::class, 'update'])->name('update');
            Route::delete('/{id}', [PesertaController::class, 'destroy'])->name('destroy');
        });


// Route group untuk peserta kursus
        Route::prefix('peserta-kursus')->name('peserta-kursus.')->group(function () {
            // Route untuk menampilkan daftar peserta kursus (index)
            // URL: /peserta-kursus
            // Nama Route: peserta-kursus.index
            Route::get('/', [PesertaKursusController::class, 'index'])->name('index');
            Route::get('/create', [PesertaKursusController::class, 'create'])->name('create');
            Route::post('/store', [PesertaKursusController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PesertaKursusController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PesertaKursusController::class, 'update'])->name('update');
            Route::delete('/{id}', [PesertaKursusController::class, 'destroy'])->name('destroy');
        });
    });

});