<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Perubahan dari ERD kit (ERD dokumen capstone perlu diperbarui):
 * - penghuni.nik: varchar(20) → text, disimpan terenkripsi (cast 'encrypted', UU PDP No. 27/2022).
 *   NIK yang sudah ada (teks biasa) ikut dienkripsi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penghuni', function (Blueprint $table) {
            $table->text('nik')->nullable()->change();
        });

        DB::table('penghuni')->whereNotNull('nik')->orderBy('id')->each(function (object $baris) {
            if (! $this->terenkripsi($baris->nik)) {
                DB::table('penghuni')->where('id', $baris->id)->update(['nik' => Crypt::encryptString($baris->nik)]);
            }
        });
    }

    public function down(): void
    {
        DB::table('penghuni')->whereNotNull('nik')->orderBy('id')->each(function (object $baris) {
            if ($this->terenkripsi($baris->nik)) {
                DB::table('penghuni')->where('id', $baris->id)->update(['nik' => Crypt::decryptString($baris->nik)]);
            }
        });

        Schema::table('penghuni', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->change();
        });
    }

    private function terenkripsi(string $nilai): bool
    {
        try {
            Crypt::decryptString($nilai);

            return true;
        } catch (DecryptException) {
            return false;
        }
    }
};
