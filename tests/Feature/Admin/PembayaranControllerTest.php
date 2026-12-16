<?php

namespace Tests\Feature\Admin;

use App\Enums\MetodeBayar;
use App\Enums\StatusPembayaran;
use App\Enums\StatusTagihan;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembayaranControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    private User $penjaga;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manager = User::factory()->manager()->create();
        $this->penjaga = User::factory()->penjaga()->create();
    }

    public function test_approving_transfer_marks_bill_paid_issues_receipt_and_notifies_tenant(): void
    {
        $pembayaran = Pembayaran::factory()->create();

        $this->actingAs($this->manager)
            ->post(route('admin.pembayaran.setujui', $pembayaran))
            ->assertRedirect();

        $pembayaran->refresh();
        $this->assertSame(StatusPembayaran::Disetujui, $pembayaran->status_verifikasi);
        $this->assertSame($this->manager->id, $pembayaran->diverifikasi_oleh);
        $this->assertMatchesRegularExpression('/^KW-\d{6}-0001$/', $pembayaran->no_kuitansi);
        $this->assertSame(StatusTagihan::Lunas, $pembayaran->tagihan->status);
        $this->assertSame(1, $pembayaran->tagihan->sewa->penghuni->user->notifikasi()->count());
    }

    public function test_rejecting_requires_reason_and_reopens_bill(): void
    {
        $tagihan = Tagihan::factory()->status(StatusTagihan::Menunggu)->create(['jatuh_tempo' => today()->addDays(5)]);
        $pembayaran = Pembayaran::factory()->create(['tagihan_id' => $tagihan->id]);

        $this->actingAs($this->manager)
            ->post(route('admin.pembayaran.tolak', $pembayaran), ['alasan_tolak' => ''])
            ->assertSessionHasErrors('alasan_tolak');

        $this->actingAs($this->manager)
            ->post(route('admin.pembayaran.tolak', $pembayaran), ['alasan_tolak' => 'Nominal kurang Rp 500.000'])
            ->assertSessionHasNoErrors();

        $pembayaran->refresh();
        $this->assertSame(StatusPembayaran::Ditolak, $pembayaran->status_verifikasi);
        $this->assertSame('Nominal kurang Rp 500.000', $pembayaran->alasan_tolak);
        $this->assertNull($pembayaran->no_kuitansi);
        $this->assertSame(StatusTagihan::BelumBayar, $pembayaran->tagihan->status);
    }

    public function test_rejected_bill_past_due_date_becomes_late(): void
    {
        $tagihan = Tagihan::factory()->status(StatusTagihan::Menunggu)->create(['jatuh_tempo' => today()->subDays(3)]);
        $pembayaran = Pembayaran::factory()->create(['tagihan_id' => $tagihan->id]);

        $this->actingAs($this->manager)->post(route('admin.pembayaran.tolak', $pembayaran), ['alasan_tolak' => 'Foto buram']);

        $this->assertSame(StatusTagihan::Terlambat, $tagihan->refresh()->status);
    }

    public function test_penjaga_cannot_verify_record_cash_or_send_reminder(): void
    {
        $pembayaran = Pembayaran::factory()->create();
        $belum = Tagihan::factory()->create();

        $this->actingAs($this->penjaga)->post(route('admin.pembayaran.setujui', $pembayaran))->assertForbidden();
        $this->actingAs($this->penjaga)->post(route('admin.pembayaran.tolak', $pembayaran), ['alasan_tolak' => 'x'])->assertForbidden();
        $this->actingAs($this->penjaga)->post(route('admin.pembayaran.tunai'), ['tagihan_id' => $belum->id, 'tanggal_bayar' => today()->toDateString()])->assertForbidden();
        $this->actingAs($this->penjaga)->post(route('admin.pembayaran.pengingat', $belum))->assertForbidden();

        $this->assertSame(StatusPembayaran::Menunggu, $pembayaran->refresh()->status_verifikasi);
        $this->assertSame(StatusTagihan::BelumBayar, $belum->refresh()->status);
    }

    public function test_penjaga_sees_bills_without_owner_actions(): void
    {
        Pembayaran::factory()->create();

        $this->actingAs($this->penjaga)
            ->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee('Menunggu manager')
            ->assertDontSee('Setujui')
            ->assertDontSee('Catat bayar tunai');
    }

    public function test_cash_payment_settles_bill_and_notifies_penjaga(): void
    {
        $tagihan = Tagihan::factory()->status(StatusTagihan::Terlambat)->create();

        $this->actingAs($this->manager)
            ->post(route('admin.pembayaran.tunai'), ['tagihan_id' => $tagihan->id, 'tanggal_bayar' => today()->toDateString()])
            ->assertRedirect(route('admin.pembayaran.index', ['periode' => $tagihan->periode]));

        $pembayaran = $tagihan->pembayaran()->sole();
        $this->assertSame(MetodeBayar::Tunai, $pembayaran->metode);
        $this->assertSame(StatusPembayaran::Disetujui, $pembayaran->status_verifikasi);
        $this->assertNotNull($pembayaran->no_kuitansi);
        $this->assertSame(StatusTagihan::Lunas, $tagihan->refresh()->status);
        $this->assertSame(1, $this->penjaga->notifikasi()->count());
    }

    public function test_reminder_creates_notification_for_unpaid_bill_only(): void
    {
        $tagihan = Tagihan::factory()->create();
        $lunas = Tagihan::factory()->status(StatusTagihan::Lunas)->create();

        $this->actingAs($this->manager)->post(route('admin.pembayaran.pengingat', $tagihan))->assertSessionHasNoErrors();
        $this->actingAs($this->manager)->post(route('admin.pembayaran.pengingat', $lunas))->assertSessionHasErrors('tagihan_id');

        $this->assertSame(1, $tagihan->sewa->penghuni->user->notifikasi()->where('jenis', 'tagihan')->count());
        $this->assertSame(0, $lunas->sewa->penghuni->user->notifikasi()->count());
    }

    public function test_receipt_pdf_is_available_after_approval(): void
    {
        $pembayaran = Pembayaran::factory()->create();
        $this->actingAs($this->manager)->get(route('admin.pembayaran.kuitansi', $pembayaran))->assertNotFound();

        $this->actingAs($this->manager)->post(route('admin.pembayaran.setujui', $pembayaran));

        $this->actingAs($this->penjaga)
            ->get(route('admin.pembayaran.kuitansi', $pembayaran))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
