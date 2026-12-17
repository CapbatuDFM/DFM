<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambahan di luar ERD kit (ERD dokumen capstone perlu diperbarui):
 * - calon_penghuni.persetujuan_data_pada: waktu calon menyetujui pemrosesan data diri (UU PDP No. 27/2022).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('calon_penghuni', function (Blueprint $table) {
            $table->timestamp('persetujuan_data_pada')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('calon_penghuni', function (Blueprint $table) {
            $table->dropColumn('persetujuan_data_pada');
        });
    }
};
