<?php

namespace Database\Factories;

use App\Models\TipeKamar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipeKamar>
 */
class TipeKamarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_tipe' => 'Size '.fake()->unique()->bothify('?#'),
            'ukuran' => '3×4 m',
            'harga_bulanan' => 2000000,
            'fasilitas' => 'Kasur, Lemari, AC',
        ];
    }
}
