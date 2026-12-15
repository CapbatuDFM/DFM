<?php

namespace Tests\Feature\Penyewa;

use App\Enums\StatusPembayaran;
use App\Enums\StatusTagihan;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TagihanPenyewaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_uploads_transfer_proof_and_owner_is_notified(): void
    {
        Storage::fake('local');
        $manager = User::factory()->manager()->create();
        $tagihan = Tagihan::factory()->create();
        $penyewa = $tagihan->sewa->penghuni->user;

        $this->actingAs($penyewa)->get(route('penyewa.tagihan'))->assertOk()->assertSee('Unggah bukti transfer');

        $this->actingAs($penyewa)
            ->post(route('penyewa.tagihan.unggah', $tagihan), [
                'bukti_transfer' => UploadedFile::fake()->image('bukti.png'),
                'tanggal_bayar' => today()->toDateString(),
                'jumlah' => '2.000.000',
            ])
            ->assertRedirect(route('penyewa.tagihan.status', $tagihan));

        $pembayaran = $tagihan->pembayaran()->sole();
        $this->assertSame(StatusPembayaran::Menunggu, $pembayaran->status_verifikasi);
        $this->assertEquals(2000000, $pembayaran->jumlah);
        Storage::disk('local')->assertExists($pembayaran->bukti_transfer);
        $this->assertSame(StatusTagihan::Menunggu, $tagihan->refresh()->status);
        $this->assertSame(1, $manager->notifikasi()->count());
    }

    public function test_tenant_cannot_pay_or_view_another_tenants_bill(): void
    {
        $tagihanOrangLain = Tagihan::factory()->create();
        $penyewa = Tagihan::factory()->create()->sewa->penghuni->user;

        $this->actingAs($penyewa)->get(route('penyewa.tagihan.status', $tagihanOrangLain))->assertForbidden();
        $this->actingAs($penyewa)
            ->post(route('penyewa.tagihan.unggah', $tagihanOrangLain), [
                'bukti_transfer' => UploadedFile::fake()->image('bukti.png'),
                'tanggal_bayar' => today()->toDateString(),
                'jumlah' => 2000000,
            ])
            ->assertForbidden();
    }

    public function test_bill_waiting_for_verification_cannot_be_paid_twice(): void
    {
        $tagihan = Tagihan::factory()->status(StatusTagihan::Menunggu)->create();

        $this->actingAs($tagihan->sewa->penghuni->user)
            ->post(route('penyewa.tagihan.unggah', $tagihan), [
                'bukti_transfer' => UploadedFile::fake()->image('bukti.png'),
                'tanggal_bayar' => today()->toDateString(),
                'jumlah' => 2000000,
            ])
            ->assertForbidden();
    }

    public function test_receipt_only_for_own_approved_payment(): void
    {
        $disetujui = Pembayaran::factory()->create(['status_verifikasi' => StatusPembayaran::Disetujui, 'no_kuitansi' => 'KW-202612-0001']);
        $menunggu = Pembayaran::factory()->create();
        $penyewa = $disetujui->tagihan->sewa->penghuni->user;

        $this->actingAs($penyewa)->get(route('penyewa.kuitansi', $disetujui))->assertOk()->assertSee('KW-202612-0001');
        $this->actingAs($penyewa)->get(route('penyewa.kuitansi.pdf', $disetujui))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->actingAs($penyewa)->get(route('penyewa.kuitansi', $menunggu))->assertForbidden();
        $this->actingAs($menunggu->tagihan->sewa->penghuni->user)->get(route('penyewa.kuitansi', $menunggu))->assertNotFound();
    }
}
