<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusKamar;
use App\Models\Fasilitas;
use App\Models\Kamar;
use App\Models\Sewa;
use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KelolaLandingTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    private User $penjaga;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->manager = User::factory()->manager()->create();
        $this->penjaga = User::factory()->penjaga()->create();
    }

    public function test_manager_replaces_hero_photo_and_adds_gallery_facility_shown_on_landing(): void
    {
        $this->actingAs($this->manager)
            ->post(route('admin.landing.foto', 'hero'), ['foto' => UploadedFile::fake()->image('gedung.png')])
            ->assertSessionHas('sukses');

        $this->actingAs($this->manager)
            ->post(route('admin.landing.fasilitas.store'), [
                'nama' => 'Rooftop', 'deskripsi' => 'Area santai di atap.', 'foto' => UploadedFile::fake()->image('rooftop.png'),
            ])
            ->assertSessionHas('sukses');

        $fasilitas = Fasilitas::query()->sole();
        Storage::disk('public')->assertExists($fasilitas->foto);
        $this->assertCount(1, Storage::disk('public')->files('landing'));

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Rooftop')
            ->assertSee('storage/landing/hero-', false)
            ->assertSee('storage/'.$fasilitas->foto, false);
    }

    public function test_replacing_and_deleting_a_facility_removes_its_old_file(): void
    {
        $lama = UploadedFile::fake()->image('lama.png')->store('fasilitas', 'public');
        $fasilitas = Fasilitas::create(['nama' => 'Dapur', 'foto' => $lama]);

        $this->actingAs($this->manager)
            ->put(route('admin.landing.fasilitas.update', $fasilitas), ['nama' => 'Dapur bersama', 'foto' => UploadedFile::fake()->image('baru.png')])
            ->assertSessionHas('sukses');

        Storage::disk('public')->assertMissing($lama);
        $baru = $fasilitas->fresh()->foto;

        $this->actingAs($this->manager)->delete(route('admin.landing.fasilitas.destroy', $fasilitas))->assertSessionHas('sukses');

        Storage::disk('public')->assertMissing($baru);
        $this->assertSame(0, Fasilitas::query()->count());
    }

    public function test_manager_adds_room_type_and_room_that_appear_available_on_landing(): void
    {
        $this->actingAs($this->manager)
            ->post(route('admin.tipe-kamar.store'), [
                'nama_tipe' => 'Size XL', 'ukuran' => '5×6 m', 'harga_bulanan' => 3000000,
                'deskripsi' => 'Paling lega, ada balkon.', 'foto' => UploadedFile::fake()->image('xl.png'),
            ])
            ->assertSessionHas('sukses');

        $tipe = TipeKamar::query()->sole();
        Storage::disk('public')->assertExists($tipe->foto);

        $this->actingAs($this->manager)
            ->post(route('admin.kamar.store'), ['kode_kamar' => '301', 'lantai' => 3, 'tipe_kamar_id' => $tipe->id])
            ->assertSessionHas('sukses');

        $this->assertSame(StatusKamar::Kosong, Kamar::query()->sole()->status);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Paling lega, ada balkon.')
            ->assertSee('1 tersedia')
            ->assertSee('storage/'.$tipe->foto, false);

        $this->actingAs($this->manager)
            ->post(route('admin.kamar.store'), ['kode_kamar' => '301', 'lantai' => 3, 'tipe_kamar_id' => $tipe->id])
            ->assertSessionHasErrors('kode_kamar');
    }

    public function test_manager_edits_room_number_floor_and_type_but_penjaga_cannot(): void
    {
        $kamar = Kamar::factory()->create(['kode_kamar' => '107', 'lantai' => 1]);
        Kamar::factory()->create(['kode_kamar' => '108']);
        $tipeBaru = TipeKamar::factory()->create();

        $this->actingAs($this->manager)
            ->put(route('admin.kamar.data', $kamar), ['kode_kamar' => '301', 'lantai' => 3, 'tipe_kamar_id' => $tipeBaru->id])
            ->assertSessionHas('sukses');

        $kamar->refresh();
        $this->assertSame(['301', 3, $tipeBaru->id], [$kamar->kode_kamar, $kamar->lantai, $kamar->tipe_kamar_id]);

        $this->actingAs($this->manager)
            ->put(route('admin.kamar.data', $kamar), ['kode_kamar' => '301', 'lantai' => 3, 'tipe_kamar_id' => $tipeBaru->id])
            ->assertSessionHasNoErrors();
        $this->actingAs($this->manager)
            ->put(route('admin.kamar.data', $kamar), ['kode_kamar' => '108', 'lantai' => 3, 'tipe_kamar_id' => $tipeBaru->id])
            ->assertSessionHasErrors('kode_kamar');

        $this->actingAs($this->penjaga)
            ->put(route('admin.kamar.data', $kamar), ['kode_kamar' => '999', 'lantai' => 1, 'tipe_kamar_id' => $tipeBaru->id])
            ->assertForbidden();
    }

    public function test_room_with_rental_history_and_room_type_in_use_cannot_be_deleted(): void
    {
        $disewa = Sewa::factory()->create()->kamar;
        $kosong = Kamar::factory()->create();

        $this->actingAs($this->manager)->delete(route('admin.kamar.destroy', $disewa))->assertSessionHas('gagal');
        $this->actingAs($this->manager)->delete(route('admin.tipe-kamar.destroy', $kosong->tipeKamar))->assertSessionHas('gagal');
        $this->actingAs($this->manager)->delete(route('admin.kamar.destroy', $kosong))->assertSessionHas('sukses');

        $this->assertModelExists($disewa);
        $this->assertModelMissing($kosong);
    }

    public function test_penjaga_cannot_manage_landing_rooms_or_room_types(): void
    {
        $tipe = TipeKamar::factory()->create();
        $kamar = Kamar::factory()->create();

        $this->actingAs($this->penjaga)->get(route('admin.landing.index'))->assertForbidden();
        $this->actingAs($this->penjaga)->post(route('admin.landing.foto', 'hero'), ['foto' => UploadedFile::fake()->image('a.png')])->assertForbidden();
        $this->actingAs($this->penjaga)->post(route('admin.kamar.store'), ['kode_kamar' => '999', 'lantai' => 1, 'tipe_kamar_id' => $tipe->id])->assertForbidden();
        $this->actingAs($this->penjaga)->delete(route('admin.kamar.destroy', $kamar))->assertForbidden();
        $this->actingAs($this->penjaga)->post(route('admin.tipe-kamar.store'), ['nama_tipe' => 'X', 'ukuran' => '1', 'harga_bulanan' => 1000000])->assertForbidden();

        $this->actingAs($this->penjaga)->get(route('admin.kamar.index'))->assertOk()->assertDontSee('+ Tambah kamar');
        $this->actingAs($this->manager)->get(route('admin.kamar.index'))->assertOk()->assertSee('+ Tambah kamar');
        $this->actingAs($this->manager)->get(route('admin.landing.index'))->assertOk();
    }
}
