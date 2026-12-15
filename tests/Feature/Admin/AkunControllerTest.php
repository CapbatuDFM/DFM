<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AkunControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_resets_penjaga_password(): void
    {
        $penjaga = User::factory()->penjaga()->create();

        $this->actingAs(User::factory()->manager()->create())
            ->post(route('admin.akun.penjaga.reset-sandi', $penjaga))
            ->assertSessionHas('akunBaru');

        $penjaga->refresh();
        $this->assertTrue($penjaga->wajib_ganti_sandi);
        $this->assertTrue(Hash::check(session('akunBaru')['sandi'], $penjaga->password));
    }

    public function test_penjaga_cannot_reset_another_penjaga_password(): void
    {
        $lain = User::factory()->penjaga()->create();

        $this->actingAs(User::factory()->penjaga()->create())
            ->post(route('admin.akun.penjaga.reset-sandi', $lain))
            ->assertForbidden();
    }

    public function test_manager_cannot_reset_a_tenant_through_penjaga_endpoint(): void
    {
        $penyewa = User::factory()->penyewa()->create();

        $this->actingAs(User::factory()->manager()->create())
            ->post(route('admin.akun.penjaga.reset-sandi', $penyewa))
            ->assertNotFound();
    }

    public function test_manager_creates_penjaga_account_with_temporary_password(): void
    {
        $this->actingAs(User::factory()->manager()->create())
            ->post(route('admin.akun.penjaga.store'), ['nama' => 'Pak Ujang', 'email' => 'ujang@renatha.id', 'no_hp' => '0812-1111-2222'])
            ->assertSessionHas('akunBaru');

        $penjaga = User::query()->where('email', 'ujang@renatha.id')->firstOrFail();
        $this->assertTrue($penjaga->isPenjaga());
        $this->assertSame('081211112222', $penjaga->no_hp);
        $this->assertTrue($penjaga->wajib_ganti_sandi);
    }
}
