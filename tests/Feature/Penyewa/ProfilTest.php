<?php

namespace Tests\Feature\Penyewa;

use App\Models\Sewa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_updates_phone_email_and_emergency_contact(): void
    {
        $penyewa = Sewa::factory()->create()->penghuni->user;

        $this->actingAs($penyewa)->put(route('penyewa.profil.update'), [
            'no_hp' => '0813-1111-2222',
            'email' => 'Baru@Contoh.id',
            'kontak_darurat' => 'Ibu',
            'no_darurat' => '0813-9999-2210',
        ])->assertSessionHasNoErrors();

        $penyewa->refresh();
        $this->assertSame('081311112222', $penyewa->no_hp);
        $this->assertSame('baru@contoh.id', $penyewa->email);
        $this->assertSame('Ibu', $penyewa->penghuni->kontak_darurat);
        $this->assertSame('081399992210', $penyewa->penghuni->no_darurat);
    }

    public function test_phone_already_used_by_another_account_is_rejected(): void
    {
        User::factory()->penyewa()->create(['no_hp' => '081311112222']);
        $penyewa = Sewa::factory()->create()->penghuni->user;

        $this->actingAs($penyewa)->put(route('penyewa.profil.update'), ['no_hp' => '081311112222'])
            ->assertSessionHasErrors('no_hp');
    }

    public function test_opening_notifications_marks_them_read(): void
    {
        $penyewa = Sewa::factory()->create()->penghuni->user;
        $penyewa->notifikasi()->create(['judul' => 'Pengingat tagihan', 'pesan' => 'Jatuh tempo 10 Des.', 'jenis' => 'tagihan']);

        $this->actingAs($penyewa)->get(route('penyewa.notifikasi'))->assertOk()->assertSee('Pengingat tagihan');

        $this->assertSame(0, $penyewa->notifikasi()->belumDibaca()->count());
    }
}
