<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\CalonPenghuniController;
use App\Http\Controllers\Admin\DaftarTungguController;
use App\Http\Controllers\Admin\InventarisController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PenghuniController;
use App\Http\Controllers\Penyewa\TagihanController as PenyewaTagihanController;
use App\Http\Controllers\Publik\BerandaController;
use App\Http\Controllers\Publik\CekStatusController;
use App\Http\Controllers\Publik\PendaftaranController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (calon penghuni, tanpa akun)
|--------------------------------------------------------------------------
*/
Route::get('/', BerandaController::class)->name('beranda');

Route::controller(PendaftaranController::class)->group(function () {
    Route::get('daftar', 'dataDiri')->name('daftar');
    Route::post('daftar', 'simpanDataDiri')->middleware('throttle:publik')->name('daftar.simpan');
    Route::get('daftar/jadwal', 'jadwal')->name('daftar.jadwal');
    Route::post('daftar/jadwal', 'simpanJadwal')->middleware('throttle:publik')->name('daftar.jadwal.simpan');
    Route::get('daftar/selesai', 'selesai')->name('daftar.selesai');
});

Route::controller(CekStatusController::class)->group(function () {
    Route::get('cek-status', 'show')->name('cek-status');
    Route::post('cek-status', 'cek')->middleware('throttle:publik')->name('cek-status.cek');
    Route::post('cek-status/dp', 'unggahDp')->middleware('throttle:publik')->name('cek-status.dp');
    Route::post('cek-status/keluar', 'keluar')->name('cek-status.keluar');
});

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

    // Kamar & penghuni (UC20–25)
    Route::get('kamar', [KamarController::class, 'index'])->name('kamar.index');
    Route::put('kamar/{kamar}', [KamarController::class, 'update'])->name('kamar.update');
    Route::get('penghuni', [PenghuniController::class, 'index'])->name('penghuni.index');
    Route::post('penghuni', [PenghuniController::class, 'store'])->name('penghuni.store');
    Route::get('penghuni/{penghuni}', [PenghuniController::class, 'show'])->name('penghuni.show');
    Route::put('penghuni/{penghuni}', [PenghuniController::class, 'update'])->name('penghuni.update');
    Route::post('penghuni/{penghuni}/keluar', [PenghuniController::class, 'keluar'])->name('penghuni.keluar');
    Route::post('penghuni/{penghuni}/reset-sandi', [PenghuniController::class, 'resetSandi'])->name('penghuni.reset-sandi');
    Route::get('penghuni/{penghuni}/ktp', [PenghuniController::class, 'ktp'])->name('penghuni.ktp');

    // Akun pengelola & akun penjaga (UC44)
    Route::get('akun', [AkunController::class, 'show'])->name('akun');
    Route::put('akun', [AkunController::class, 'update'])->name('akun.update');
    Route::post('akun/penjaga', [AkunController::class, 'storePenjaga'])->name('akun.penjaga.store');
    Route::post('akun/penjaga/{penjaga}/reset-sandi', [AkunController::class, 'resetSandiPenjaga'])->name('akun.penjaga.reset-sandi');
    Route::post('akun/penjaga/{penjaga}/aktif', [AkunController::class, 'aktifPenjaga'])->name('akun.penjaga.aktif');

    // Calon penghuni & daftar tunggu (UC26–28, UC35–36)
    Route::get('calon-penghuni', [CalonPenghuniController::class, 'index'])->name('calon-penghuni.index');
    Route::post('calon-penghuni/{calon}/survei-selesai', [CalonPenghuniController::class, 'surveiSelesai'])->name('calon-penghuni.survei-selesai');
    Route::post('calon-penghuni/{calon}/batal', [CalonPenghuniController::class, 'batal'])->name('calon-penghuni.batal');
    Route::post('pembayaran-dp/{dp}/verifikasi', [CalonPenghuniController::class, 'verifikasiDp'])->name('calon-penghuni.verifikasi-dp');
    Route::get('pembayaran-dp/{dp}/bukti', [CalonPenghuniController::class, 'buktiDp'])->name('calon-penghuni.bukti-dp');
    Route::get('daftar-tunggu', [DaftarTungguController::class, 'index'])->name('daftar-tunggu.index');
    Route::post('daftar-tunggu/{antrean}/tawarkan/{kamar}', [DaftarTungguController::class, 'tawarkan'])->name('daftar-tunggu.tawarkan');
    Route::post('daftar-tunggu/{antrean}/batal-tawaran', [DaftarTungguController::class, 'batalTawaran'])->name('daftar-tunggu.batal-tawaran');
    Route::post('daftar-tunggu/{antrean}/keluarkan', [DaftarTungguController::class, 'keluarkan'])->name('daftar-tunggu.keluarkan');

    // Pembayaran sewa (UC37–41). Aksi verifikasi/tunai/pengingat dijaga Gate 'pemilik'.
    Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('pembayaran/tunai', [PembayaranController::class, 'tunai'])->name('pembayaran.tunai');
    Route::post('pembayaran/{pembayaran}/setujui', [PembayaranController::class, 'setujui'])->name('pembayaran.setujui');
    Route::post('pembayaran/{pembayaran}/tolak', [PembayaranController::class, 'tolak'])->name('pembayaran.tolak');
    Route::get('pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    Route::get('pembayaran/{pembayaran}/kuitansi', [PembayaranController::class, 'kuitansi'])->name('pembayaran.kuitansi');
    Route::post('tagihan/{tagihan}/pengingat', [PembayaranController::class, 'pengingat'])->name('pembayaran.pengingat');

    // Modul yang belum dibangun.
    foreach ([
        'dashboard' => 'Dashboard',
        'laporan-kerusakan.index' => 'Laporan kerusakan',
        'kebersihan.index' => 'Kebersihan',
        'laporan.index' => 'Laporan',
        'notifikasi' => 'Notifikasi',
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
    // Tagihan & pembayaran (UC08–11)
    Route::get('tagihan', [PenyewaTagihanController::class, 'index'])->name('tagihan');
    Route::get('tagihan/riwayat', [PenyewaTagihanController::class, 'riwayat'])->name('riwayat');
    Route::get('tagihan/{tagihan}/bayar', [PenyewaTagihanController::class, 'bayar'])->name('tagihan.bayar');
    Route::post('tagihan/{tagihan}/bayar', [PenyewaTagihanController::class, 'unggah'])->name('tagihan.unggah');
    Route::get('tagihan/{tagihan}/status', [PenyewaTagihanController::class, 'status'])->name('tagihan.status');
    Route::get('kuitansi/{pembayaran}', [PenyewaTagihanController::class, 'kuitansi'])->name('kuitansi');
    Route::get('kuitansi/{pembayaran}/pdf', [PenyewaTagihanController::class, 'kuitansiPdf'])->name('kuitansi.pdf');

    foreach (['beranda' => 'Beranda', 'kamar' => 'Kamar saya', 'lapor' => 'Lapor kerusakan', 'profil' => 'Profil'] as $nama => $judul) {
        Route::view($nama === 'beranda' ? '/' : $nama, 'penyewa.segera', ['judul' => $judul, 'aktif' => $nama])->name($nama);
    }
});

require __DIR__.'/auth.php';
