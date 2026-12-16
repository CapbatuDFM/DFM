<?php

namespace Database\Factories;

use App\Enums\StatusCalon;
use App\Enums\StatusVerifikasiDp;
use App\Models\CalonPenghuni;
use App\Models\PembayaranDp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PembayaranDp>
 */
class PembayaranDpFactory extends Factory
{
    public function definition(): array
    {
        return [
            'calon_penghuni_id' => CalonPenghuni::factory()->status(StatusCalon::Dp),
            'jumlah' => 500000,
            'tanggal_bayar' => today(),
            'bukti_transfer' => 'bukti-dp/contoh.png',
            'status_verifikasi' => StatusVerifikasiDp::Menunggu,
        ];
    }
}
