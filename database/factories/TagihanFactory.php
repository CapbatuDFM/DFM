<?php

namespace Database\Factories;

use App\Enums\StatusTagihan;
use App\Models\Sewa;
use App\Models\Tagihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tagihan>
 */
class TagihanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sewa_id' => Sewa::factory(),
            'periode' => now()->format('Y-m'),
            'jumlah' => 2000000,
            'jatuh_tempo' => now()->startOfMonth()->day(10),
            'status' => StatusTagihan::BelumBayar,
        ];
    }

    public function status(StatusTagihan $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
