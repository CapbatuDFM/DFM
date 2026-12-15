<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (calon penghuni)
|--------------------------------------------------------------------------
*/
Route::view('/', 'publik.segera')->name('beranda');

/*
|--------------------------------------------------------------------------
| Panel pengelola (pemilik & penjaga)
|--------------------------------------------------------------------------
| Pemilik = generalisasi penjaga. Aksi khusus pemilik dijaga Gate 'pemilik'.
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:pemilik,penjaga', 'wajib.ganti.sandi'])->group(function () {
    foreach ([
        'dashboard' => 'Dashboard',
        'kamar.index' => 'Status kamar',
        'penghuni.index' => 'Data penghuni',
        'daftar-tunggu.index' => 'Daftar tunggu',
        'pembayaran.index' => 'Pembayaran',
        'inventaris.index' => 'Inventaris barang',
        'laporan-kerusakan.index' => 'Laporan kerusakan',
        'calon-penghuni.index' => 'Calon penghuni',
        'kebersihan.index' => 'Kebersihan',
        'laporan.index' => 'Laporan',
        'notifikasi' => 'Notifikasi',
        'akun' => 'Akun & kata sandi',
    ] as $nama => $judul) {
        Route::view(str_replace(['.index', 'dashboard'], ['', ''], $nama) ?: '/', 'admin.segera', ['judul' => $judul])->name($nama);
    }
});

/*
|--------------------------------------------------------------------------
| Portal penyewa (mobile)
|--------------------------------------------------------------------------
*/
Route::prefix('penyewa')->name('penyewa.')->middleware(['auth', 'role:penyewa', 'wajib.ganti.sandi'])->group(function () {
    foreach (['beranda' => 'Beranda', 'tagihan' => 'Tagihan', 'kamar' => 'Kamar saya', 'lapor' => 'Lapor kerusakan', 'profil' => 'Profil'] as $nama => $judul) {
        Route::view($nama === 'beranda' ? '/' : $nama, 'penyewa.segera', ['judul' => $judul, 'aktif' => $nama])->name($nama);
    }
});

require __DIR__.'/auth.php';
