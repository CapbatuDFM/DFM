<?php

namespace Database\Factories;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kamar>
 */
class KamarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_kamar' => (string) fake()->unique()->numberBetween(101, 999),
            'tipe_kamar_id' => TipeKamar::factory(),
            'lantai' => 2,
            'status' => StatusKamar::Kosong,
        ];
    }

    public function terisi(): static
    {
        return $this->state(fn () => ['status' => StatusKamar::Terisi]);
    }
}
