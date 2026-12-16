<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\CalonPenghuniController;
use App\Http\Controllers\Admin\DaftarTungguController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventarisController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\KebersihanController;
use App\Http\Controllers\Admin\KualitasDataController;
use App\Http\Controllers\Admin\LandingController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LaporanKerusakanController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PenghuniController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\TipeKamarController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Penyewa\BerandaController as BerandaPenyewaController;
use App\Http\Controllers\Penyewa\KamarController as KamarPenyewaController;
use App\Http\Controllers\Penyewa\KebersihanController as KebersihanPenyewaController;
use App\Http\Controllers\Penyewa\LaporanController as LaporanPenyewaController;
use App\Http\Controllers\Penyewa\ProfilController;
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
| Panel pengelola (manager & penjaga)
|--------------------------------------------------------------------------
| Manager = generalisasi penjaga. Aksi khusus manager dijaga Gate 'manager'.
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:manager,penjaga', 'wajib.ganti.sandi'])->group(function () {
    // Inventaris (UC29–32)
    Route::get('inventaris', [InventarisController::class, 'index'])->name('inventaris.index');
    Route::get('inventaris/riwayat', [InventarisController::class, 'riwayat'])->name('inventaris.riwayat');
    Route::post('inventaris', [InventarisController::class, 'store'])->name('inventaris.store');
    Route::put('inventaris/{barang}', [InventarisController::class, 'update'])->name('inventaris.update');
    Route::post('inventaris/{barang}/transaksi', [InventarisController::class, 'transaksi'])->name('inventaris.transaksi');

    // Kamar & penghuni (UC20–25)
    Route::get('kamar', [KamarController::class, 'index'])->name('kamar.index');
    Route::put('kamar/{kamar}', [KamarController::class, 'update'])->name('kamar.update');
    Route::post('kamar', [KamarController::class, 'store'])->name('kamar.store');
    Route::put('kamar/{kamar}/data', [KamarController::class, 'ubahData'])->name('kamar.data');
    Route::delete('kamar/{kamar}', [KamarController::class, 'destroy'])->name('kamar.destroy');
    Route::post('tipe-kamar', [TipeKamarController::class, 'store'])->name('tipe-kamar.store');
    Route::put('tipe-kamar/{tipeKamar}', [TipeKamarController::class, 'update'])->name('tipe-kamar.update');
    Route::delete('tipe-kamar/{tipeKamar}', [TipeKamarController::class, 'destroy'])->name('tipe-kamar.destroy');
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

    // Pembayaran sewa (UC37–41). Aksi verifikasi/tunai/pengingat dijaga Gate 'manager'.
    Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('pembayaran/tunai', [PembayaranController::class, 'tunai'])->name('pembayaran.tunai');
    Route::post('pembayaran/{pembayaran}/setujui', [PembayaranController::class, 'setujui'])->name('pembayaran.setujui');
    Route::post('pembayaran/{pembayaran}/tolak', [PembayaranController::class, 'tolak'])->name('pembayaran.tolak');
    Route::get('pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    Route::get('pembayaran/{pembayaran}/kuitansi', [PembayaranController::class, 'kuitansi'])->name('pembayaran.kuitansi');
    Route::post('tagihan/{tagihan}/pengingat', [PembayaranController::class, 'pengingat'])->name('pembayaran.pengingat');

    // Laporan kerusakan & kebersihan (UC33–34)
    Route::get('laporan-kerusakan', [LaporanKerusakanController::class, 'index'])->name('laporan-kerusakan.index');
    Route::post('laporan-kerusakan/{laporan}/proses', [LaporanKerusakanController::class, 'proses'])->name('laporan-kerusakan.proses');
    Route::post('laporan-kerusakan/{laporan}/selesai', [LaporanKerusakanController::class, 'selesai'])->name('laporan-kerusakan.selesai');
    Route::get('laporan-kerusakan/{laporan}/foto', [LaporanKerusakanController::class, 'foto'])->name('laporan-kerusakan.foto');
    Route::get('kebersihan', [KebersihanController::class, 'index'])->name('kebersihan.index');
    Route::post('kebersihan/{permintaan}/jadwalkan', [KebersihanController::class, 'jadwalkan'])->name('kebersihan.jadwalkan');
    Route::post('kebersihan/{permintaan}/selesai', [KebersihanController::class, 'selesai'])->name('kebersihan.selesai');
    Route::get('notifikasi', NotifikasiController::class)->name('notifikasi');
    Route::get('pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::post('pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');

    // Kelola landing page (khusus manager; otorisasi di Form Request / Gate).
    Route::get('landing', [LandingController::class, 'index'])->name('landing.index');
    Route::post('landing/foto/{slot}', [LandingController::class, 'simpanFoto'])->name('landing.foto');
    Route::delete('landing/foto/{slot}', [LandingController::class, 'hapusFoto'])->name('landing.foto.hapus');
    Route::post('landing/fasilitas', [LandingController::class, 'simpanFasilitas'])->name('landing.fasilitas.store');
    Route::put('landing/fasilitas/{fasilitas}', [LandingController::class, 'ubahFasilitas'])->name('landing.fasilitas.update');
    Route::delete('landing/fasilitas/{fasilitas}', [LandingController::class, 'hapusFasilitas'])->name('landing.fasilitas.destroy');

    // Dashboard (UC19) dan laporan khusus manager (UC42–43; otorisasi di LaporanRequest).
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
    Route::get('laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');

    // Cek kualitas data (khusus manager).
    Route::middleware('can:manager')->group(function () {
        Route::get('kualitas-data', [KualitasDataController::class, 'index'])->name('kualitas-data.index');
        Route::get('kualitas-data/excel', [KualitasDataController::class, 'excel'])->name('kualitas-data.excel');
    });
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

    Route::get('/', BerandaPenyewaController::class)->name('beranda');
    Route::get('kamar', KamarPenyewaController::class)->name('kamar');
    Route::get('lapor', [LaporanPenyewaController::class, 'index'])->name('lapor');
    Route::post('lapor', [LaporanPenyewaController::class, 'store'])->name('lapor.store');
    Route::get('laporan/{laporan}', [LaporanPenyewaController::class, 'show'])->name('laporan.show');
    Route::get('laporan/{laporan}/foto', [LaporanPenyewaController::class, 'foto'])->name('laporan.foto');
    Route::get('kebersihan', [KebersihanPenyewaController::class, 'index'])->name('kebersihan');
    Route::post('kebersihan', [KebersihanPenyewaController::class, 'store'])->name('kebersihan.store');
    Route::get('profil', [ProfilController::class, 'show'])->name('profil');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('notifikasi', NotifikasiController::class)->name('notifikasi');
});

require __DIR__.'/auth.php';
