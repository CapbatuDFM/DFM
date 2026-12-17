<?php

namespace Tests\Feature\Publik;

use App\Enums\StatusCalon;
use App\Enums\StatusSurvei;
use App\Enums\StatusVerifikasiDp;
use App\Models\CalonPenghuni;
use App\Models\PembayaranDp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PendaftaranCalonTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_flow_creates_candidate_with_code_and_survey(): void
    {
        config(['renatha.jam_survei' => ['10.00', '13.00']]);
        $penjaga = User::factory()->penjaga()->create();
        $tanggal = today()->addDays(2)->toDateString();

        $this->post(route('daftar.simpan'), [
            'nama' => 'Fajar Nugroho',
            'no_hp' => '0857-1120-4418',
            'rencana_masuk' => now()->addMonth()->format('Y-m'),
            'setuju' => '1',
        ])->assertRedirect(route('daftar.jadwal'));

        $this->post(route('daftar.jadwal.simpan'), ['tanggal' => $tanggal, 'jam' => '10.00'])
            ->assertRedirect(route('daftar.selesai'));

        $calon = CalonPenghuni::query()->with('surveiTerakhir')->sole();
        $this->assertSame('085711204418', $calon->no_hp);
        $this->assertSame(StatusCalon::Daftar, $calon->status);
        $this->assertMatchesRegularExpression('/^RL-\d{4}-\d{2}$/', $calon->kode_daftar);
        $this->assertSame($tanggal, $calon->surveiTerakhir->tanggal->toDateString());
        $this->assertSame('10.00', $calon->surveiTerakhir->jamTampil());
        $this->assertSame(1, $penjaga->notifikasi()->count());
        $this->assertNotNull($calon->persetujuan_data_pada);

        $this->get(route('daftar.selesai'))->assertOk()->assertSee($calon->kode_daftar);
    }

    public function test_registration_is_rejected_without_data_consent(): void
    {
        $this->post(route('daftar.simpan'), [
            'nama' => 'Fajar Nugroho',
            'no_hp' => '0857-1120-4418',
            'rencana_masuk' => now()->addMonth()->format('Y-m'),
        ])->assertSessionHasErrors(['setuju' => 'Anda harus menyetujui penggunaan data diri untuk melanjutkan.']);

        $this->assertNull(session('pendaftaran'));
    }

    public function test_consent_time_is_stored_and_shown_to_admin(): void
    {
        $this->travelTo(now()->setTime(9, 30));
        config(['renatha.jam_survei' => ['10.00']]);

        $this->post(route('daftar.simpan'), [
            'nama' => 'Fajar Nugroho',
            'no_hp' => '085711204418',
            'rencana_masuk' => now()->addMonth()->format('Y-m'),
            'setuju' => 'on',
        ])->assertSessionDoesntHaveErrors();

        $this->assertArrayNotHasKey('setuju', session('pendaftaran'));

        $this->post(route('daftar.jadwal.simpan'), ['tanggal' => today()->addDay()->toDateString(), 'jam' => '10.00']);

        $calon = CalonPenghuni::query()->sole();
        $this->assertTrue($calon->persetujuan_data_pada->equalTo(now()->startOfSecond()));

        $this->actingAs(User::factory()->penjaga()->create())
            ->get(route('admin.calon-penghuni.index'))
            ->assertSee('Setuju data diri: '.tanggal(now(), 'j M Y, H.i'));
    }

    public function test_survey_date_or_time_outside_options_is_rejected(): void
    {
        config(['renatha.jam_survei' => ['10.00', '13.00']]);

        $this->withSession(['pendaftaran' => ['nama' => 'A', 'no_hp' => '081211112222', 'rencana_masuk' => now()->addMonth()->format('Y-m-01')]])
            ->post(route('daftar.jadwal.simpan'), ['tanggal' => today()->toDateString(), 'jam' => '21.00'])
            ->assertSessionHasErrors(['tanggal', 'jam']);

        $this->assertDatabaseCount('calon_penghuni', 0);
    }

    public function test_status_check_requires_matching_code_and_phone(): void
    {
        $calon = CalonPenghuni::factory()->create(['kode_daftar' => 'RL-2612-07', 'no_hp' => '081299991111']);

        $this->post(route('cek-status.cek'), ['kode_daftar' => 'RL-2612-07', 'no_hp' => '081200000000'])
            ->assertSessionHasErrors('kode_daftar');

        $this->post(route('cek-status.cek'), ['kode_daftar' => 'rl-2612-07', 'no_hp' => '0812-9999-1111'])
            ->assertRedirect(route('cek-status'))
            ->assertSessionHas('cek_calon', $calon->id);
    }

    public function test_candidate_uploads_dp_after_survey_and_owner_is_notified(): void
    {
        Storage::fake('local');
        config(['renatha.nominal_dp' => 500000]);
        $manager = User::factory()->manager()->create();
        $calon = CalonPenghuni::factory()->status(StatusCalon::Survei)->create();

        $this->withSession(['cek_calon' => $calon->id])
            ->post(route('cek-status.dp'), [
                'bukti_transfer' => UploadedFile::fake()->image('dp.png'),
                'tanggal_bayar' => today()->toDateString(),
            ])
            ->assertRedirect(route('cek-status'));

        $dp = PembayaranDp::query()->sole();
        $this->assertEquals(500000, $dp->jumlah);
        $this->assertSame(StatusVerifikasiDp::Menunggu, $dp->status_verifikasi);
        Storage::disk('local')->assertExists($dp->bukti_transfer);
        $this->assertSame(StatusCalon::Dp, $calon->refresh()->status);
        $this->assertSame(1, $manager->notifikasi()->count());
    }

    public function test_dp_cannot_be_uploaded_before_survey_is_done(): void
    {
        $calon = CalonPenghuni::factory()->create();
        $calon->jadwalSurvei()->create(['tanggal' => today()->addDay(), 'jam' => '10:00', 'status' => StatusSurvei::Dijadwalkan]);

        $this->withSession(['cek_calon' => $calon->id])
            ->post(route('cek-status.dp'), [
                'bukti_transfer' => UploadedFile::fake()->image('dp.png'),
                'jumlah' => 500000,
                'tanggal_bayar' => today()->toDateString(),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('pembayaran_dp', 0);
    }
}
