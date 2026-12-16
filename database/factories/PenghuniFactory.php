<?php

namespace Database\Factories;

use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Penghuni>
 */
class PenghuniFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->penyewa(),
            'alamat_asal' => fake()->city(),
            'kontak_darurat' => 'Orang tua',
            'no_darurat' => '0811'.fake()->numerify('########'),
        ];
    }
}
