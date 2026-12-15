<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Skema Renatha Living, persis dari docs/erd/ERD-Renatha-Living.dbml.
 *
 * Tambahan di luar ERD (perlu ikut diperbarui di dokumen capstone):
 * - kamar.status menerima nilai `ditawarkan`.
 * - jadwal_survei.catatan (catatan opsional dari form survei).
 * - daftar_tunggu.ditawarkan_pada (kapan kamar ditawarkan ke antrean #1).
 * - laporan_kerusakan.catatan_penanganan (catatan dari penjaga ke penyewa).
 * - notifikasi.tautan (halaman tujuan saat notifikasi diklik).
 * - kamar.catatan (mis. alasan perbaikan).
 * - sewa.tanggal_berakhir (akhir kontrak sesuai "lama sewa" di form Tambah penghuni).
 * - laporan_kerusakan.barang dan .urgensi (biasa/mendesak), sesuai form Lapor kerusakan.
 * - permintaan_kebersihan.layanan (yang dibersihkan) dan .boleh_masuk (izin masuk saat penghuni tidak di kamar).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipe_kamar', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tipe')->unique();
            $table->string('ukuran');
            $table->decimal('harga_bulanan', 12, 2);
            $table->text('fasilitas')->nullable();
            $table->timestamps();
        });

        Schema::create('kamar', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kamar')->unique();
            $table->foreignId('tipe_kamar_id')->constrained('tipe_kamar');
            $table->unsignedTinyInteger('lantai');
            $table->string('status', 20)->default('kosong')->index();
            $table->string('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('calon_penghuni', function (Blueprint $table) {
            $table->id();
            $table->string('kode_daftar')->unique();
            $table->string('nama');
            $table->string('no_hp', 20);
            $table->string('email')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->foreignId('tipe_kamar_id')->nullable()->constrained('tipe_kamar')->nullOnDelete();
            $table->date('rencana_masuk')->nullable();
            $table->string('status', 20)->default('daftar')->index();
            $table->timestamps();
        });

        Schema::create('jadwal_survei', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calon_penghuni_id')->constrained('calon_penghuni')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam');
            $table->text('catatan')->nullable();
            $table->string('status', 20)->default('dijadwalkan');
            $table->timestamps();
            $table->index(['tanggal', 'jam']);
        });

        Schema::create('pembayaran_dp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calon_penghuni_id')->constrained('calon_penghuni')->cascadeOnDelete();
            $table->decimal('jumlah', 12, 2);
            $table->date('tanggal_bayar');
            $table->string('bukti_transfer');
            $table->string('status_verifikasi', 20)->default('menunggu');
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('daftar_tunggu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calon_penghuni_id')->unique()->constrained('calon_penghuni')->cascadeOnDelete();
            $table->date('tanggal_dp')->index();
            $table->unsignedInteger('posisi')->nullable();
            $table->foreignId('kamar_ditawarkan_id')->nullable()->constrained('kamar')->nullOnDelete();
            $table->timestamp('ditawarkan_pada')->nullable();
            $table->string('status', 20)->default('menunggu');
            $table->timestamps();
        });

        Schema::create('penghuni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('calon_penghuni_id')->nullable()->constrained('calon_penghuni')->nullOnDelete();
            $table->string('nik', 20)->nullable();
            $table->text('alamat_asal')->nullable();
            $table->string('kontak_darurat')->nullable();
            $table->string('no_darurat', 20)->nullable();
            $table->string('foto_ktp')->nullable();
            $table->timestamps();
        });

        Schema::create('sewa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained('penghuni')->cascadeOnDelete();
            $table->foreignId('kamar_id')->constrained('kamar');
            $table->date('tanggal_masuk');
            $table->date('tanggal_berakhir');
            $table->date('tanggal_keluar')->nullable();
            $table->decimal('harga_sewa', 12, 2);
            $table->string('status', 20)->default('aktif')->index();
            $table->timestamps();
        });

        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sewa_id')->constrained('sewa')->cascadeOnDelete();
            $table->char('periode', 7);
            $table->decimal('jumlah', 12, 2);
            $table->date('jatuh_tempo');
            $table->string('status', 20)->default('belum_bayar')->index();
            $table->timestamps();
            $table->unique(['sewa_id', 'periode']);
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')->constrained('tagihan')->cascadeOnDelete();
            $table->date('tanggal_bayar');
            $table->decimal('jumlah', 12, 2);
            $table->string('metode', 20);
            $table->string('bukti_transfer')->nullable();
            $table->string('status_verifikasi', 20)->default('menunggu')->index();
            $table->text('alasan_tolak')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->string('no_kuitansi')->nullable()->unique();
            $table->timestamps();
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->text('pesan');
            $table->string('jenis', 30);
            $table->string('tautan')->nullable();
            $table->boolean('sudah_dibaca')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'sudah_dibaca']);
        });

        Schema::create('laporan_kerusakan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained('penghuni')->cascadeOnDelete();
            $table->foreignId('kamar_id')->constrained('kamar');
            $table->string('kategori');
            $table->string('barang')->nullable();
            $table->string('urgensi', 20)->default('biasa');
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->string('status', 20)->default('baru')->index();
            $table->text('catatan_penanganan')->nullable();
            $table->foreignId('ditangani_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_lapor');
            $table->dateTime('tanggal_selesai')->nullable();
            $table->timestamps();
        });

        Schema::create('permintaan_kebersihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained('penghuni')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('slot', 20);
            $table->string('layanan')->nullable();
            $table->boolean('boleh_masuk')->default(false);
            $table->text('catatan')->nullable();
            $table->string('status', 20)->default('diminta')->index();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('selesai_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('kategori');
            $table->string('satuan', 30);
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(0);
            $table->timestamps();
        });

        Schema::create('transaksi_barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barang')->cascadeOnDelete();
            $table->string('jenis', 10);
            $table->unsignedInteger('jumlah');
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->foreignId('permintaan_kebersihan_id')->nullable()->constrained('permintaan_kebersihan')->nullOnDelete();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach ([
            'fasilitas', 'transaksi_barang', 'barang', 'permintaan_kebersihan', 'laporan_kerusakan',
            'notifikasi', 'pembayaran', 'tagihan', 'sewa', 'penghuni', 'daftar_tunggu',
            'pembayaran_dp', 'jadwal_survei', 'calon_penghuni', 'kamar', 'tipe_kamar',
        ] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
