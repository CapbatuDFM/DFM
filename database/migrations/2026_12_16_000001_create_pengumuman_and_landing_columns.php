<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambahan di luar ERD kit (ERD dokumen capstone perlu diperbarui):
 * - tabel pengumuman: riwayat pengumuman penjaga/manager ke penghuni (target semua atau per lantai)
 * - tipe_kamar.foto dan tipe_kamar.deskripsi: dikelola manager untuk landing page
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('judul', 100);
            $table->text('pesan');
            $table->unsignedTinyInteger('lantai')->nullable()->comment('null = semua penghuni');
            $table->unsignedInteger('jumlah_penerima')->default(0);
            $table->timestamps();
        });

        Schema::table('tipe_kamar', function (Blueprint $table) {
            $table->string('deskripsi')->nullable()->after('harga_bulanan');
            $table->string('foto')->nullable()->after('fasilitas');
        });
    }

    public function down(): void
    {
        Schema::table('tipe_kamar', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'foto']);
        });

        Schema::dropIfExists('pengumuman');
    }
};
