<?php

namespace Tests\Feature\Penyewa;

use App\Enums\JenisTransaksi;
use App\Enums\StatusKebersihan;
use App\Models\Barang;
use App\Models\PermintaanKebersihan;
use App\Models\Sewa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class KebersihanTest extends TestCase
{
    use RefreshDatabase;

    private User $penyewa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->penyewa = Sewa::factory()->create()->penghuni->user;
    }

    /** @return array<string, mixed> */
    private function permintaan(array $ubah = []): array
    {
        return array_merge([
            'layanan' => ['Sapu dan pel', 'Buang sampah'],
            'tanggal' => today()->addDay()->toDateString(),
            'slot' => '08.00–10.30',
            'boleh_masuk' => '1',
            'catatan' => 'Sampah di bawah meja.',
        ], $ubah);
    }

    public function test_tenant_requests_cleaning_in_service_hours_and_staff_is_notified(): void
    {
        $penjaga = User::factory()->penjaga()->create();

        $this->actingAs($this->penyewa)
            ->post(route('penyewa.kebersihan.store'), $this->permintaan())
            ->assertRedirect(route('penyewa.kebersihan'))
            ->assertSessionHasNoErrors();

        $permintaan = PermintaanKebersihan::query()->sole();
        $this->assertSame('08.00–10.30', $permintaan->slot);
        $this->assertSame('Sapu dan pel, Buang sampah', $permintaan->layanan);
        $this->assertTrue($permintaan->boleh_masuk);
        $this->assertSame(StatusKebersihan::Diminta, $permintaan->status);
        $this->assertSame(1, $penjaga->notifikasi()->count());
    }

    public function test_slot_outside_service_hours_is_rejected(): void
    {
        $this->actingAs($this->penyewa)
            ->post(route('penyewa.kebersihan.store'), $this->permintaan(['slot' => '13.00–15.00']))
            ->assertSessionHasErrors('slot');

        $this->assertDatabaseCount('permintaan_kebersihan', 0);
    }

    public function test_today_slot_that_has_passed_is_rejected(): void
    {
        $this->travelTo(Carbon::today()->setTime(11, 0));

        $this->actingAs($this->penyewa)
            ->post(route('penyewa.kebersihan.store'), $this->permintaan(['tanggal' => today()->toDateString(), 'slot' => '08.00–10.30']))
            ->assertSessionHasErrors('slot');

        $this->actingAs($this->penyewa)
            ->post(route('penyewa.kebersihan.store'), $this->permintaan(['tanggal' => today()->toDateString(), 'slot' => '10.30–13.00']))
            ->assertSessionHasNoErrors();

        $this->travelTo(Carbon::today()->setTime(13, 30));

        $this->actingAs($this->penyewa)
            ->post(route('penyewa.kebersihan.store'), $this->permintaan(['tanggal' => today()->toDateString(), 'slot' => '10.30–13.00', 'layanan' => ['Ganti sprei']]))
            ->assertSessionHasErrors('slot');

        $this->assertDatabaseCount('permintaan_kebersihan', 1);
    }

    public function test_past_date_and_empty_service_are_rejected(): void
    {
        $this->actingAs($this->penyewa)
            ->post(route('penyewa.kebersihan.store'), $this->permintaan(['tanggal' => today()->subDay()->toDateString(), 'layanan' => []]))
            ->assertSessionHasErrors(['tanggal', 'layanan']);
    }

    public function test_staff_schedules_then_finishes_and_used_items_leave_inventory(): void
    {
        $penjaga = User::factory()->penjaga()->create();
        $kantong = Barang::factory()->create(['nama_barang' => 'Kantong sampah', 'kategori' => 'Kebersihan', 'stok' => 5, 'stok_minimum' => 1]);
        $permintaan = $this->penyewa->penghuni->permintaanKebersihan()->create([
            'tanggal' => today()->addDay(), 'slot' => '08.00–10.30', 'layanan' => 'Buang sampah', 'status' => StatusKebersihan::Diminta,
        ]);

        $this->actingAs($penjaga)->post(route('admin.kebersihan.jadwalkan', $permintaan))->assertSessionHasNoErrors();
        $this->assertSame(StatusKebersihan::Dijadwalkan, $permintaan->refresh()->status);

        $this->actingAs($penjaga)
            ->post(route('admin.kebersihan.selesai', $permintaan), ['barang' => [$kantong->id => 2]])
            ->assertSessionHasNoErrors();

        $permintaan->refresh();
        $this->assertSame(StatusKebersihan::Selesai, $permintaan->status);
        $this->assertNotNull($permintaan->selesai_pada);
        $this->assertSame(3, $kantong->refresh()->stok);
        $transaksi = $permintaan->transaksiBarang()->sole();
        $this->assertSame(JenisTransaksi::Keluar, $transaksi->jenis);
        $this->assertSame(2, $transaksi->jumlah);
        $this->assertSame(2, $this->penyewa->notifikasi()->count());
    }
}
