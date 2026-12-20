<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Foto asli kos menjadi foto bawaan di public/images. Hanya mengubah data yang sudah ada;
 * database baru mendapat foto yang sama dari DatabaseSeeder.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['Size M' => 'images/kamar/size-m.jpg', 'Size L' => 'images/kamar/size-l.jpg'] as $tipe => $foto) {
            DB::table('tipe_kamar')->where('nama_tipe', $tipe)->update(['foto' => $foto]);
        }

        if (DB::table('fasilitas')->doesntExist()) {
            return;
        }

        foreach ([
            ['parkir', 'Garasi mobil & parkir motor', 'Garasi mobil dan area parkir motor yang luas.'],
            ['dapur', 'Dapur & ruang makan bersama', 'Dapur lengkap dan ruang makan untuk semua penghuni.'],
            ['lobby', 'Lobby & resepsionis', 'Resepsionis dan penjaga 24 jam, dilengkapi CCTV.'],
            ['mushola', 'Mushola', 'Mushola di dalam lobby.'],
        ] as [$kunci, $nama, $deskripsi]) {
            $foto = "images/fasilitas/{$kunci}.jpg";
            $fasilitas = DB::table('fasilitas')->where('nama', 'like', "%{$kunci}%");

            if ($fasilitas->exists()) {
                $fasilitas->update(['foto' => $foto]);
            } else {
                DB::table('fasilitas')->insert([
                    'nama' => $nama, 'deskripsi' => $deskripsi, 'foto' => $foto,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Foto lama tidak disimpan, jadi tidak ada yang dikembalikan.
    }
};
