<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\StatistikController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN & REGISTER - CUSTOM)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // =====================
    // DASHBOARD
    // =====================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // =====================
    // MAHASISWA (CRUD)
    // =====================
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa.index');

    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
        ->name('mahasiswa.store');

    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])
        ->name('mahasiswa.destroy');

    // =====================
    // LAPORAN
    // =====================
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    // =====================
    // STATISTIK
    // =====================
    Route::get('/statistik', [StatistikController::class, 'index'])
        ->name('statistik.index');

    // =====================
    // KALENDER
    // =====================
    Route::get('/kalender', [KalenderController::class, 'index'])
        ->name('kalender.index');

    // =====================
    // LOGOUT
    // =====================
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');
});

/*
|--------------------------------------------------------------------------
| HOME (OPTIONAL)
|--------------------------------------------------------------------------
*/
Route::get('/home', [HomeController::class, 'index'])
    ->name('home');
