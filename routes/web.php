<?php

use App\Http\Controllers\Admin\InventarisController;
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
    // Inventaris (UC29–32)
    Route::get('inventaris', [InventarisController::class, 'index'])->name('inventaris.index');
    Route::get('inventaris/riwayat', [InventarisController::class, 'riwayat'])->name('inventaris.riwayat');
    Route::post('inventaris', [InventarisController::class, 'store'])->name('inventaris.store');
    Route::put('inventaris/{barang}', [InventarisController::class, 'update'])->name('inventaris.update');
    Route::post('inventaris/{barang}/transaksi', [InventarisController::class, 'transaksi'])->name('inventaris.transaksi');

    // Modul yang belum dibangun.
    foreach ([
        'dashboard' => 'Dashboard',
        'kamar.index' => 'Status kamar',
        'penghuni.index' => 'Data penghuni',
        'daftar-tunggu.index' => 'Daftar tunggu',
        'pembayaran.index' => 'Pembayaran',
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
