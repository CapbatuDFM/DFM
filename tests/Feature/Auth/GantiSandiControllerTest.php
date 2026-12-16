<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GantiSandiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_with_initial_password_cannot_open_other_pages(): void
    {
        $this->actingAs(User::factory()->penyewa()->wajibGantiSandi()->create())
            ->get(route('penyewa.beranda'))
            ->assertRedirect(route('sandi.ganti'));
    }

    public function test_changing_password_clears_the_obligation_and_opens_the_portal(): void
    {
        $user = User::factory()->penyewa()->wajibGantiSandi()->create();

        $this->actingAs($user)
            ->put(route('sandi.simpan'), [
                'sandi_lama' => 'password',
                'password' => 'sandibaru123',
                'password_confirmation' => 'sandibaru123',
            ])
            ->assertRedirect(route('penyewa.beranda'));

        $user->refresh();
        $this->assertFalse($user->wajib_ganti_sandi);
        $this->assertTrue(Hash::check('sandibaru123', $user->password));
    }

    public function test_wrong_initial_password_is_rejected(): void
    {
        $this->actingAs(User::factory()->penyewa()->wajibGantiSandi()->create())
            ->put(route('sandi.simpan'), [
                'sandi_lama' => 'keliru',
                'password' => 'sandibaru123',
                'password_confirmation' => 'sandibaru123',
            ])
            ->assertSessionHasErrors(['sandi_lama' => 'Sandi awal/lama tidak cocok.']);
    }

    public function test_new_password_without_numbers_is_rejected(): void
    {
        $this->actingAs(User::factory()->penyewa()->wajibGantiSandi()->create())
            ->put(route('sandi.simpan'), [
                'sandi_lama' => 'password',
                'password' => 'hanyahuruf',
                'password_confirmation' => 'hanyahuruf',
            ])
            ->assertSessionHasErrors(['password' => 'sandi baru harus mengandung angka.']);
    }
}
