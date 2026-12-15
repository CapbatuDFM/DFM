<?php

namespace Database\Factories;

use App\Enums\StatusKamar;
use App\Enums\StatusSewa;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Sewa aktif: kamar otomatis berstatus terisi.
 *
 * @extends Factory<Sewa>
 */
class SewaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'penghuni_id' => Penghuni::factory(),
            'kamar_id' => Kamar::factory()->terisi(),
            'tanggal_masuk' => now()->subMonths(3)->startOfDay(),
            'tanggal_berakhir' => now()->addMonths(9)->startOfDay(),
            'harga_sewa' => 2000000,
            'status' => StatusSewa::Aktif,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Sewa $sewa) {
            if ($sewa->status === StatusSewa::Aktif) {
                $sewa->kamar->update(['status' => StatusKamar::Terisi]);
            }
        });
    }
}
