<?php

namespace Database\Factories;

use App\Enums\StatusAntrean;
use App\Enums\StatusCalon;
use App\Models\CalonPenghuni;
use App\Models\DaftarTunggu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DaftarTunggu>
 */
class DaftarTungguFactory extends Factory
{
    public function definition(): array
    {
        return [
            'calon_penghuni_id' => CalonPenghuni::factory()->status(StatusCalon::Antre),
            'tanggal_dp' => today()->subDays(10),
            'status' => StatusAntrean::Menunggu,
        ];
    }
}
