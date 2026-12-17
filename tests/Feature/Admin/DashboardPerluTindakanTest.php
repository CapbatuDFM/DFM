<?php

namespace Tests\Feature\Admin;

use App\Enums\JenisTransaksi;
use App\Enums\StatusKamar;
use App\Enums\StatusTagihan;
use App\Models\Barang;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\TransaksiBarang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPerluTindakanTest extends TestCase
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

    /**
     * Membuat lima jenis data yang bertentangan.
     *
     * @return array{kamar: Kamar, sewa: Sewa, barang: Barang, antrean: DaftarTunggu, tagihan: Tagihan}
     */
    private function buatDataBermasalah(): array
    {
        $kamar = Kamar::factory()->terisi()->create(['kode_kamar' => '105']);

        $sewa = Sewa::factory()->create();
        $sewa->kamar->update(['kode_kamar' => '203', 'status' => StatusKamar::Kosong]);

        $barang = Barang::factory()->create(['nama_barang' => 'Gas LPG 3 kg', 'stok' => 5]);
        TransaksiBarang::create(['barang_id' => $barang->id, 'jenis' => JenisTransaksi::Masuk, 'jumlah' => 3, 'tanggal' => today(), 'dicatat_oleh' => $this->penjaga->id]);

        DaftarTunggu::factory()->create(['posisi' => 1]);
        $antrean = DaftarTunggu::factory()->create(['posisi' => 1]);

        $tagihan = Tagihan::factory()->create([
            'periode' => now()->subMonth()->format('Y-m'),
            'jatuh_tempo' => today()->subDays(3),
            'status' => StatusTagihan::BelumBayar,
        ]);

        return compact('kamar', 'sewa', 'barang', 'antrean', 'tagihan');
    }

    public function test_manager_sees_every_data_problem_with_a_link_to_fix_it(): void
    {
        $data = $this->buatDataBermasalah();

        $this->actingAs($this->manager)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('tercatat terisi, tapi tidak ada penghuninya', false)
            ->assertSee(route('admin.kamar.index'), false)
            ->assertSee('tercatat kosong, padahal '.$data['sewa']->penghuni->user->nama.' masih menyewa', false)
            ->assertSee(route('admin.penghuni.show', $data['sewa']->penghuni), false)
            ->assertSee('tertulis 5, tapi menurut riwayat masuk/keluar seharusnya 3', false)
            ->assertSee(route('admin.inventaris.riwayat', ['barang' => $data['barang']->id]), false)
            ->assertSee('sama-sama di antrean nomor 1', false)
            ->assertSee(route('admin.daftar-tunggu.index'), false)
            ->assertSee('sudah lewat jatuh tempo tapi belum ditandai terlambat', false)
            ->assertSee(route('admin.pembayaran.index', ['periode' => $data['tagihan']->periode]), false)
            ->assertDontSee('Tidak ada yang perlu ditindaklanjuti.');
    }

    public function test_penjaga_sees_operational_problems_but_not_billing_status(): void
    {
        $this->buatDataBermasalah();

        $this->actingAs($this->penjaga)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('tercatat terisi, tapi tidak ada penghuninya', false)
            ->assertSee('masih menyewa', false)
            ->assertSee('seharusnya 3', false)
            ->assertSee('sama-sama di antrean nomor 1', false)
            ->assertDontSee('belum ditandai terlambat');
    }

    public function test_items_disappear_after_data_is_fixed(): void
    {
        $data = $this->buatDataBermasalah();

        $data['kamar']->update(['status' => StatusKamar::Perbaikan]);
        $data['sewa']->kamar->update(['status' => StatusKamar::Terisi]);
        TransaksiBarang::create(['barang_id' => $data['barang']->id, 'jenis' => JenisTransaksi::Masuk, 'jumlah' => 2, 'tanggal' => today(), 'dicatat_oleh' => $this->penjaga->id]);
        $data['antrean']->update(['posisi' => 2]);
        $this->artisan('tagihan:tandai-terlambat')->assertSuccessful();

        $this->actingAs($this->manager)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('tidak ada penghuninya')
            ->assertDontSee('masih menyewa')
            ->assertDontSee('menurut riwayat masuk/keluar')
            ->assertDontSee('sama-sama di antrean')
            ->assertDontSee('belum ditandai terlambat')
            ->assertSee('Tidak ada yang perlu ditindaklanjuti.');
    }
}
