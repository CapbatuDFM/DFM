<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusAntrean;
use App\Enums\StatusCalon;
use App\Enums\StatusKamar;
use App\Enums\StatusSurvei;
use App\Enums\StatusVerifikasiDp;
use App\Models\CalonPenghuni;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use App\Models\PembayaranDp;
use App\Models\TipeKamar;
use App\Models\User;
use App\Services\DaftarTungguService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DaftarTungguTest extends TestCase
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

    public function test_penjaga_confirms_survey_so_candidate_can_pay_dp(): void
    {
        $calon = CalonPenghuni::factory()->create();
        $calon->jadwalSurvei()->create(['tanggal' => today(), 'jam' => '10:00', 'status' => StatusSurvei::Dijadwalkan]);

        $this->actingAs($this->penjaga)
            ->post(route('admin.calon-penghuni.survei-selesai', $calon))
            ->assertRedirect();

        $this->assertSame(StatusCalon::Survei, $calon->refresh()->status);
        $this->assertSame(StatusSurvei::Selesai, $calon->surveiTerakhir->status);
    }

    public function test_penjaga_cannot_verify_dp(): void
    {
        $dp = PembayaranDp::factory()->create();

        $this->actingAs($this->penjaga)
            ->post(route('admin.calon-penghuni.verifikasi-dp', $dp), ['keputusan' => 'terima'])
            ->assertForbidden();

        $this->assertSame(StatusVerifikasiDp::Menunggu, $dp->refresh()->status_verifikasi);
    }

    public function test_accepted_dp_puts_candidate_in_queue_ordered_by_dp_verification_date(): void
    {
        $lama = DaftarTunggu::factory()->create(['tanggal_dp' => today()->subDays(20)]);
        $dp = PembayaranDp::factory()->create();

        $this->actingAs($this->manager)
            ->post(route('admin.calon-penghuni.verifikasi-dp', $dp), ['keputusan' => 'terima'])
            ->assertRedirect();

        $baru = $dp->calonPenghuni->refresh()->daftarTunggu;
        $this->assertSame(StatusVerifikasiDp::Diterima, $dp->refresh()->status_verifikasi);
        $this->assertSame($this->manager->id, $dp->diverifikasi_oleh);
        $this->assertSame(StatusCalon::Antre, $dp->calonPenghuni->status);
        $this->assertSame(today()->toDateString(), $baru->tanggal_dp->toDateString());
        $this->assertSame(1, $lama->refresh()->posisi);
        $this->assertSame(2, $baru->posisi);
    }

    public function test_queue_order_follows_dp_date_not_registration_date(): void
    {
        $daftarDuluan = DaftarTunggu::factory()->create(['tanggal_dp' => today()->subDays(2)]);
        $dpDuluan = DaftarTunggu::factory()->create(['tanggal_dp' => today()->subDays(9)]);
        app(DaftarTungguService::class)->susunUlangPosisi();

        $this->assertSame(1, $dpDuluan->refresh()->posisi);
        $this->assertSame(2, $daftarDuluan->refresh()->posisi);
        $this->assertSame(1, app(DaftarTungguService::class)->posisi($dpDuluan->calonPenghuni));
    }

    public function test_rejected_dp_does_not_enter_queue(): void
    {
        $dp = PembayaranDp::factory()->create();

        $this->actingAs($this->manager)
            ->post(route('admin.calon-penghuni.verifikasi-dp', $dp), ['keputusan' => 'tolak'])
            ->assertRedirect();

        $this->assertSame(StatusVerifikasiDp::Ditolak, $dp->refresh()->status_verifikasi);
        $this->assertSame(StatusCalon::Dp, $dp->calonPenghuni->status);
        $this->assertDatabaseCount('daftar_tunggu', 0);
    }

    public function test_empty_room_is_offered_to_first_matching_queue_only(): void
    {
        $tipe = TipeKamar::factory()->create();
        $kamar = Kamar::factory()->create(['tipe_kamar_id' => $tipe->id]);
        $pertama = DaftarTunggu::factory()->create(['tanggal_dp' => today()->subDays(9)]);
        $kedua = DaftarTunggu::factory()->create(['tanggal_dp' => today()->subDays(2)]);

        $this->actingAs($this->penjaga)
            ->post(route('admin.daftar-tunggu.tawarkan', [$kedua, $kamar]))
            ->assertSessionHasErrors('kamar');

        $this->actingAs($this->penjaga)
            ->post(route('admin.daftar-tunggu.tawarkan', [$pertama, $kamar]))
            ->assertSessionHasNoErrors();

        $this->assertSame(StatusAntrean::Ditawarkan, $pertama->refresh()->status);
        $this->assertSame($kamar->id, $pertama->kamar_ditawarkan_id);
        $this->assertSame(StatusKamar::Ditawarkan, $kamar->refresh()->status);
    }

    public function test_offered_candidate_becomes_resident_and_leaves_queue(): void
    {
        $kamar = Kamar::factory()->create(['status' => StatusKamar::Ditawarkan]);
        $antrean = DaftarTunggu::factory()->create([
            'status' => StatusAntrean::Ditawarkan, 'kamar_ditawarkan_id' => $kamar->id, 'posisi' => 1,
        ]);
        $berikutnya = DaftarTunggu::factory()->create(['tanggal_dp' => today()->subDay(), 'posisi' => 2]);
        $calon = $antrean->calonPenghuni;

        $this->actingAs($this->penjaga)->post(route('admin.penghuni.store'), [
            'nama' => $calon->nama,
            'no_hp' => $calon->no_hp,
            'kamar_id' => $kamar->id,
            'tanggal_masuk' => today()->toDateString(),
            'lama_bulan' => 6,
            'calon_penghuni_id' => $calon->id,
        ])->assertSessionHasNoErrors();

        $this->assertSame(StatusCalon::JadiPenghuni, $calon->refresh()->status);
        $this->assertSame(StatusAntrean::Diterima, $antrean->refresh()->status);
        $this->assertSame(StatusKamar::Terisi, $kamar->refresh()->status);
        $this->assertSame(1, $berikutnya->refresh()->posisi);
    }
}
