<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesPeranTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('penyewa.beranda'))->assertRedirect(route('login'));
    }

    public function test_penyewa_is_forbidden_from_admin_panel(): void
    {
        $this->actingAs(User::factory()->penyewa()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_penjaga_is_forbidden_from_tenant_portal(): void
    {
        $this->actingAs(User::factory()->penjaga()->create())
            ->get(route('penyewa.beranda'))
            ->assertForbidden();
    }

    public function test_penjaga_does_not_see_laporan_menu_but_manager_does(): void
    {
        $this->actingAs(User::factory()->penjaga()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('<span>Laporan</span>', false);

        $this->actingAs(User::factory()->manager()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('<span>Laporan</span>', false);
    }
}
