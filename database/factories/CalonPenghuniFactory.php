<?php

namespace Database\Factories;

use App\Enums\StatusCalon;
use App\Models\CalonPenghuni;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CalonPenghuni>
 */
class CalonPenghuniFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_daftar' => fake()->unique()->numerify('RL-'.now()->format('ym').'-##'),
            'nama' => fake()->name(),
            'no_hp' => fake()->unique()->numerify('0812########'),
            'tipe_kamar_id' => null,
            'rencana_masuk' => now()->addMonth()->startOfMonth(),
            'status' => StatusCalon::Daftar,
        ];
    }

    public function status(StatusCalon $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
