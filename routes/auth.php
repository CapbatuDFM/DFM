<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\GantiSandiController;
use App\Http\Controllers\Auth\LupaSandiController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // Pemilik & penjaga
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    // Portal penyewa (mobile)
    Route::get('penyewa/masuk', [AuthenticatedSessionController::class, 'createPenyewa'])->name('penyewa.login');
    Route::get('penyewa/lupa-sandi', LupaSandiController::class)->name('penyewa.lupa-sandi');

    // Lupa sandi pemilik (reset lewat email)
    Route::get('lupa-sandi', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('lupa-sandi', [PasswordResetLinkController::class, 'store'])->middleware('throttle:6,1')->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('ganti-sandi', [GantiSandiController::class, 'edit'])->name('sandi.ganti');
    Route::put('ganti-sandi', [GantiSandiController::class, 'update'])->name('sandi.simpan');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
