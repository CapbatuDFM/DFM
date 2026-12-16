<?php

namespace Tests\Feature;

use App\Enums\StatusSewa;
use App\Enums\StatusTagihan;
use App\Models\Sewa;
use App\Models\Tagihan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagihanCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_generate_creates_one_bill_per_active_lease_and_is_idempotent(): void
    {
        $aktif = Sewa::factory()->create(['harga_sewa' => 2500000]);
        Sewa::factory()->create(['status' => StatusSewa::Selesai, 'tanggal_keluar' => now()->subMonth()]);

        $this->artisan('tagihan:generate', ['--bulan' => now()->format('Y-m')])->assertSuccessful();
        $this->artisan('tagihan:generate', ['--bulan' => now()->format('Y-m')])->assertSuccessful();

        $tagihan = Tagihan::query()->sole();
        $this->assertSame($aktif->id, $tagihan->sewa_id);
        $this->assertSame(now()->format('Y-m'), $tagihan->periode);
        $this->assertEquals(2500000, $tagihan->jumlah);
        $this->assertSame(StatusTagihan::BelumBayar, $tagihan->status);
    }

    public function test_unpaid_bills_past_due_are_marked_late(): void
    {
        $lewat = Tagihan::factory()->create(['jatuh_tempo' => today()->subDay()]);
        $belum = Tagihan::factory()->create(['jatuh_tempo' => today()]);
        $menunggu = Tagihan::factory()->status(StatusTagihan::Menunggu)->create(['jatuh_tempo' => today()->subDays(5)]);

        $this->artisan('tagihan:tandai-terlambat')->assertSuccessful();

        $this->assertSame(StatusTagihan::Terlambat, $lewat->refresh()->status);
        $this->assertSame(StatusTagihan::BelumBayar, $belum->refresh()->status);
        $this->assertSame(StatusTagihan::Menunggu, $menunggu->refresh()->status);
    }
}
