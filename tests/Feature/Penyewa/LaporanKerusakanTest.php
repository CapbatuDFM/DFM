<?php

namespace Tests\Feature\Penyewa;

use App\Enums\StatusLaporan;
use App\Models\LaporanKerusakan;
use App\Models\Sewa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanKerusakanTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_flows_from_new_to_done_with_tenant_notifications(): void
    {
        Storage::fake('local');
        $sewa = Sewa::factory()->create();
        $penyewa = $sewa->penghuni->user;
        $penjaga = User::factory()->penjaga()->create();

        $this->actingAs($penyewa)->post(route('penyewa.lapor.store'), [
            'kategori' => 'Listrik',
            'barang' => 'AC',
            'deskripsi' => 'AC tidak dingin sejak kemarin. Sudah dibersihkan filternya.',
            'urgensi' => 'mendesak',
            'foto' => UploadedFile::fake()->image('ac.png'),
        ])->assertSessionHasNoErrors();

        $laporan = LaporanKerusakan::query()->sole();
        $this->assertSame($sewa->kamar_id, $laporan->kamar_id);
        $this->assertSame(StatusLaporan::Baru, $laporan->status);
        $this->assertTrue($laporan->mendesak());
        $this->assertSame('AC tidak dingin sejak kemarin', $laporan->judul());
        Storage::disk('local')->assertExists($laporan->foto);
        $this->assertSame(1, $penjaga->notifikasi()->count());

        $this->actingAs($penjaga)->post(route('admin.laporan-kerusakan.proses', $laporan), ['catatan_penanganan' => ''])
            ->assertSessionHasErrors('catatan_penanganan');
        $this->actingAs($penjaga)->post(route('admin.laporan-kerusakan.proses', $laporan), ['catatan_penanganan' => 'Teknisi datang besok 10.00.'])
            ->assertSessionHasNoErrors();
        $this->assertSame(StatusLaporan::Diproses, $laporan->refresh()->status);
        $this->assertSame($penjaga->id, $laporan->ditangani_oleh);

        $this->actingAs($penjaga)->post(route('admin.laporan-kerusakan.selesai', $laporan))->assertSessionHasNoErrors();
        $laporan->refresh();
        $this->assertSame(StatusLaporan::Selesai, $laporan->status);
        $this->assertNotNull($laporan->tanggal_selesai);
        $this->assertSame(2, $penyewa->notifikasi()->count());

        $this->actingAs($penyewa)->get(route('penyewa.laporan.show', $laporan))->assertOk()->assertSee('Teknisi datang besok 10.00.');
    }

    public function test_tenant_cannot_open_another_tenants_report(): void
    {
        $lain = Sewa::factory()->create();
        $laporan = LaporanKerusakan::create([
            'penghuni_id' => $lain->penghuni_id, 'kamar_id' => $lain->kamar_id, 'kategori' => 'Air',
            'deskripsi' => 'Keran bocor.', 'status' => StatusLaporan::Baru, 'tanggal_lapor' => now(),
        ]);
        $penyewa = Sewa::factory()->create()->penghuni->user;

        $this->actingAs($penyewa)->get(route('penyewa.laporan.show', $laporan))->assertForbidden();
    }
}
