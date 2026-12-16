<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusSewa;
use App\Models\Kamar;
use App\Models\Notifikasi;
use App\Models\Pengumuman;
use App\Models\Sewa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengumumanTest extends TestCase
{
    use RefreshDatabase;

    private User $penjaga;

    private User $lantai1;

    private User $lantai2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->penjaga = User::factory()->penjaga()->create();
        $this->lantai1 = $this->penyewaDiLantai(1);
        $this->lantai2 = $this->penyewaDiLantai(2);
    }

    private function penyewaDiLantai(int $lantai, StatusSewa $status = StatusSewa::Aktif): User
    {
        return Sewa::factory()
            ->for(Kamar::factory()->state(['lantai' => $lantai]))
            ->create(['status' => $status])
            ->penghuni->user;
    }

    public function test_announcement_to_one_floor_reaches_only_active_tenants_on_that_floor(): void
    {
        $sudahKeluar = $this->penyewaDiLantai(2, StatusSewa::Selesai);
        $akunNonaktif = $this->penyewaDiLantai(2);
        $akunNonaktif->update(['status_aktif' => false]);

        $this->actingAs($this->penjaga)
            ->post(route('admin.pengumuman.store'), ['target' => '2', 'judul' => 'Air lantai 2 sudah diisi', 'pesan' => 'Tandon sudah penuh.'])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $pengumuman = Pengumuman::query()->sole();
        $this->assertSame(2, $pengumuman->lantai);
        $this->assertSame(1, $pengumuman->jumlah_penerima);

        $this->assertSame([$this->lantai2->id], Notifikasi::query()->pluck('user_id')->all());
        $this->assertSame('Pengumuman: Air lantai 2 sudah diisi', Notifikasi::query()->sole()->judul);
        $this->assertFalse(Notifikasi::query()->whereIn('user_id', [$this->lantai1->id, $sudahKeluar->id, $akunNonaktif->id])->exists());
    }

    public function test_announcement_to_everyone_reaches_all_active_tenants_and_shows_on_their_home(): void
    {
        $this->actingAs($this->penjaga)
            ->post(route('admin.pengumuman.store'), ['target' => 'semua', 'judul' => 'Listrik padam', 'pesan' => 'Pemadaman PLN pukul 13.00.'])
            ->assertSessionHas('sukses');

        $this->assertSame(2, Notifikasi::query()->count());

        $this->actingAs($this->lantai1)
            ->get(route('penyewa.beranda'))
            ->assertOk()
            ->assertSee('Pengumuman')
            ->assertSee('Pemadaman PLN pukul 13.00.');
    }

    public function test_floor_without_rooms_is_rejected_and_tenants_cannot_send(): void
    {
        $this->actingAs($this->penjaga)
            ->post(route('admin.pengumuman.store'), ['target' => '9', 'judul' => 'Tes', 'pesan' => 'Tes'])
            ->assertSessionHasErrors('target');

        $this->actingAs($this->lantai1)
            ->post(route('admin.pengumuman.store'), ['target' => 'semua', 'judul' => 'Tes', 'pesan' => 'Tes'])
            ->assertForbidden();

        $this->assertSame(0, Pengumuman::query()->count());
    }

    public function test_manager_and_penjaga_can_open_the_page(): void
    {
        Pengumuman::factory()->create(['user_id' => $this->penjaga->id, 'judul' => 'Air sudah diisi']);

        $this->actingAs($this->penjaga)->get(route('admin.pengumuman.index'))->assertOk()->assertSee('Air sudah diisi');
        $this->actingAs(User::factory()->manager()->create())->get(route('admin.pengumuman.index'))->assertOk();
    }
}
