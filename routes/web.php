<?php

use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\SaldoController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Halaman awal: arahkan sesuai status login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/onboarding', fn () => view('onboarding'))->name('onboarding');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.proses');

    Route::get('/lupa-password', [ResetPasswordController::class, 'showLupaPassword'])->name('password.request');
    Route::post('/lupa-password', [ResetPasswordController::class, 'kirimOtp'])->name('password.email');
    Route::get('/verifikasi', [ResetPasswordController::class, 'showVerifikasi'])->name('password.verify.form');
    Route::post('/verifikasi', [ResetPasswordController::class, 'verifikasiOtp'])->name('password.verify');
    Route::get('/password-baru', [ResetPasswordController::class, 'showPasswordBaru'])->name('password.reset.form');
    Route::post('/password-baru', [ResetPasswordController::class, 'simpanPasswordBaru'])->name('password.update');
});

// Hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/saldo', [SaldoController::class, 'create'])->name('saldo.create');
    Route::post('/saldo', [SaldoController::class, 'store'])->name('saldo.store');

    Route::get('/transaksi/baru', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/analisis', [AnalisisController::class, 'index'])->name('analisis.index');

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::put('/profil/avatar', [ProfilController::class, 'updateAvatar'])->name('profil.avatar');
});
