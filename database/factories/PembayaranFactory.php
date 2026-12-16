<?php

namespace Database\Factories;

use App\Enums\MetodeBayar;
use App\Enums\StatusPembayaran;
use App\Enums\StatusTagihan;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tagihan_id' => Tagihan::factory()->status(StatusTagihan::Menunggu),
            'tanggal_bayar' => today(),
            'jumlah' => 2000000,
            'metode' => MetodeBayar::Transfer,
            'bukti_transfer' => 'bukti-bayar/contoh.png',
            'status_verifikasi' => StatusPembayaran::Menunggu,
        ];
    }
}
