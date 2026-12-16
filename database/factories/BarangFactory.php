<?php

namespace Database\Factories;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Barang>
 */
class BarangFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_barang' => fake()->randomElement(['Sabun cuci piring', 'Tisu toilet', 'Gas LPG 3 kg', 'Pewangi lantai']).' '.fake()->unique()->numerify('###'),
            'kategori' => 'Kebersihan',
            'satuan' => 'buah',
            'stok' => 10,
            'stok_minimum' => 3,
        ];
    }
}
