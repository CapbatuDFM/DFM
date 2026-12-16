<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use App\Models\Sewa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KamarControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_grid_shows_occupant_name(): void
    {
        $sewa = Sewa::factory()->create();

        $this->actingAs(User::factory()->penjaga()->create())
            ->get(route('admin.kamar.index'))
            ->assertOk()
            ->assertSee($sewa->kamar->kode_kamar)
            ->assertSee($sewa->penghuni->user->nama);
    }

    public function test_empty_room_can_be_marked_under_repair_with_note(): void
    {
        $kamar = Kamar::factory()->create();

        $this->actingAs(User::factory()->penjaga()->create())
            ->put(route('admin.kamar.update', $kamar), ['status' => 'perbaikan', 'catatan' => 'plafon bocor'])
            ->assertSessionHas('sukses');

        $kamar->refresh();
        $this->assertSame(StatusKamar::Perbaikan, $kamar->status);
        $this->assertSame('plafon bocor', $kamar->catatan);
    }

    public function test_repair_without_note_is_rejected(): void
    {
        $kamar = Kamar::factory()->create();

        $this->actingAs(User::factory()->penjaga()->create())
            ->put(route('admin.kamar.update', $kamar), ['status' => 'perbaikan'])
            ->assertSessionHasErrors(['catatan' => 'Tulis apa yang sedang diperbaiki.']);
    }

    public function test_occupied_room_status_cannot_be_changed_manually(): void
    {
        $sewa = Sewa::factory()->create();

        $this->actingAs(User::factory()->penjaga()->create())
            ->put(route('admin.kamar.update', $sewa->kamar), ['status' => 'kosong'])
            ->assertSessionHas('gagal');

        $this->assertSame(StatusKamar::Terisi, $sewa->kamar->refresh()->status);
    }
}
