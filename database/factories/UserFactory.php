<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'no_hp' => '08'.fake()->unique()->numerify('##########'),
            'password' => static::$password ??= Hash::make('password'),
            'role' => Role::Penjaga,
            'status_aktif' => true,
            'wajib_ganti_sandi' => false,
            'remember_token' => Str::random(10),
        ];
    }

    public function manager(): static
    {
        return $this->state(fn () => ['role' => Role::Manager]);
    }

    public function penjaga(): static
    {
        return $this->state(fn () => ['role' => Role::Penjaga]);
    }

    public function penyewa(): static
    {
        return $this->state(fn () => ['role' => Role::Penyewa, 'email' => null]);
    }

    public function wajibGantiSandi(): static
    {
        return $this->state(fn () => ['wajib_ganti_sandi' => true]);
    }
}
