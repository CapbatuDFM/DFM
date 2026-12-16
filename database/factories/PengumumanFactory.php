<?php

namespace Database\Factories;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengumuman>
 */
class PengumumanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->penjaga(),
            'judul' => 'Air sudah diisi',
            'pesan' => 'Tandon air sudah terisi penuh.',
            'lantai' => null,
            'jumlah_penerima' => 0,
        ];
    }
}
