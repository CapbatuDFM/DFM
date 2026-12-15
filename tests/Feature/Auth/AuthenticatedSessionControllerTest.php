<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticatedSessionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_pages_render(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk sebagai');
        $this->get(route('penyewa.login'))->assertOk()->assertSee('Portal Penyewa');
    }

    public function test_pemilik_logs_in_with_email_and_lands_on_admin_dashboard(): void
    {
        $pemilik = User::factory()->pemilik()->create(['email' => 'pemilik@renatha.id']);

        $this->post(route('login.store'), ['login' => 'pemilik@renatha.id', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($pemilik);
    }

    public function test_penyewa_logs_in_with_formatted_phone_number_and_lands_on_portal(): void
    {
        $penyewa = User::factory()->penyewa()->create(['no_hp' => '081233011043']);

        $this->post(route('login.store'), ['login' => '+62 812-3301-1043', 'password' => 'password'])
            ->assertRedirect(route('penyewa.beranda'));

        $this->assertAuthenticatedAs($penyewa);
    }

    public function test_wrong_password_is_rejected_with_indonesian_message(): void
    {
        User::factory()->penjaga()->create(['email' => 'penjaga@renatha.id']);

        $this->from(route('login'))
            ->post(route('login.store'), ['login' => 'penjaga@renatha.id', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['login' => 'Email/No. HP atau kata sandi salah.']);

        $this->assertGuest();
    }

    public function test_deactivated_account_cannot_log_in(): void
    {
        User::factory()->penyewa()->create(['no_hp' => '081200001111', 'status_aktif' => false]);

        $this->post(route('login.store'), ['login' => '081200001111', 'password' => 'password'])
            ->assertSessionHasErrors(['login' => 'Akun ini sudah dinonaktifkan. Hubungi pengelola kos.']);

        $this->assertGuest();
    }

    public function test_first_login_is_redirected_to_change_password(): void
    {
        User::factory()->penyewa()->wajibGantiSandi()->create(['no_hp' => '081355219087']);

        $this->post(route('login.store'), ['login' => '081355219087', 'password' => 'password'])
            ->assertRedirect(route('sandi.ganti'));
    }

    public function test_logout_returns_penyewa_to_portal_login(): void
    {
        $this->actingAs(User::factory()->penyewa()->create())
            ->post(route('logout'))
            ->assertRedirect(route('penyewa.login'));

        $this->assertGuest();
    }
}
