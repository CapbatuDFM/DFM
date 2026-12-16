<?php

namespace Tests\Feature\Admin;

use App\Enums\JenisTransaksi;
use App\Enums\StatusAntrean;
use App\Enums\StatusKamar;
use App\Enums\StatusTagihan;
use App\Exports\KualitasDataExport;
use App\Models\Barang;
use App\Models\CalonPenghuni;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\TransaksiBarang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class KualitasDataTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manager = User::factory()->manager()->create();
    }

    /** @return array<string, mixed> */
    private function hasil(): array
    {
        return $this->actingAs($this->manager)
            ->get(route('admin.kualitas-data.index'))
            ->assertOk()
            ->viewData('hasil');
    }

    /**
     * Daftar data bermasalah untuk satu pemeriksaan (dicari dari awal judulnya) di satu dimensi.
     *
     * @param  array<string, mixed>  $hasil
     * @return list<string>
     */
    private function masalah(array $hasil, string $dimensi, string $awalanJudul): array
    {
        $d = collect($hasil['dimensi'])->firstWhere('kode', $dimensi);

        return collect($d['pemeriksaan'])->first(fn (array $p) => str_starts_with($p['judul'], $awalanJudul))['masalah'];
    }

    private function barangKonsisten(string $nama, int $stok, int $minimum = 2): Barang
    {
        $barang = Barang::factory()->create(['nama_barang' => $nama, 'stok' => $stok, 'stok_minimum' => $minimum]);
        TransaksiBarang::create([
            'barang_id' => $barang->id, 'jenis' => JenisTransaksi::Masuk, 'jumlah' => $stok, 'tanggal' => today(), 'dicatat_oleh' => $this->manager->id,
        ]);

        return $barang;
    }

    public function test_only_manager_can_open_data_quality_page_and_export(): void
    {
        $this->actingAs(User::factory()->penjaga()->create())->get(route('admin.kualitas-data.index'))->assertForbidden();
        $this->actingAs(User::factory()->penjaga()->create())->get(route('admin.kualitas-data.excel'))->assertForbidden();
        $this->actingAs(User::factory()->penyewa()->create())->get(route('admin.kualitas-data.index'))->assertForbidden();

        $this->actingAs($this->manager)->get(route('admin.kualitas-data.index'))->assertOk()->assertSee('Skor total');
    }

    public function test_menu_is_shown_to_manager_only(): void
    {
        $this->actingAs($this->manager)->get(route('admin.dashboard'))->assertSee('Kualitas Data');
        $this->actingAs(User::factory()->penjaga()->create())->get(route('admin.dashboard'))->assertDontSee('Kualitas Data');
    }

    public function test_clean_data_scores_one_hundred_percent(): void
    {
        $penghuni = Penghuni::factory()->create(['nik' => '3273011204990011']);
        Sewa::factory()->create(['penghuni_id' => $penghuni->id]);
        CalonPenghuni::factory()->create(['email' => 'calon@contoh.id']);
        $this->barangKonsisten('Gas LPG 3 kg', 5);

        $hasil = $this->hasil();

        $this->assertSame(100.0, $hasil['skor']);
        $this->assertSame(0, $hasil['bermasalah']);
        $this->assertGreaterThan(0, $hasil['total']);
    }

    public function test_incomplete_data_is_detected_under_completeness(): void
    {
        $tanpaNik = Penghuni::factory()->create(['nik' => null]);
        Penghuni::factory()->create(['nik' => '3273011204990011']);
        CalonPenghuni::factory()->create(['nama' => 'Tanpa Email', 'email' => null]);
        CalonPenghuni::factory()->create(['email' => 'ada@contoh.id']);
        $this->barangKonsisten('Pewangi lantai', 3, minimum: 0);

        $hasil = $this->hasil();

        $this->assertSame([$tanpaNik->user->nama.': NIK kosong'], $this->masalah($hasil, 'completeness', 'Penghuni tanpa NIK'));
        $this->assertCount(1, $this->masalah($hasil, 'completeness', 'Calon penghuni tanpa email'));
        $this->assertStringStartsWith('Tanpa Email', $this->masalah($hasil, 'completeness', 'Calon penghuni tanpa email')[0]);
        $this->assertSame(['Pewangi lantai'], $this->masalah($hasil, 'completeness', 'Barang dengan stok minimum 0'));

        $completeness = collect($hasil['dimensi'])->firstWhere('kode', 'completeness');
        $this->assertSame(5, $completeness['total']);
        $this->assertSame(3, $completeness['bermasalah']);
        $this->assertSame(40.0, $completeness['skor']);
    }

    public function test_duplicates_are_detected_under_uniqueness(): void
    {
        CalonPenghuni::factory()->create(['no_hp' => '081211112222', 'email' => 'a@contoh.id']);
        CalonPenghuni::factory()->create(['no_hp' => '081211112222', 'email' => 'b@contoh.id']);
        CalonPenghuni::factory()->create(['no_hp' => '081233334444', 'email' => 'c@contoh.id']);
        $this->barangKonsisten('Sabun cuci piring', 4);
        $this->barangKonsisten('SABUN CUCI PIRING', 4);

        $hasil = $this->hasil();

        $this->assertCount(2, $this->masalah($hasil, 'uniqueness', 'No. HP calon penghuni dobel'));
        $this->assertCount(2, $this->masalah($hasil, 'uniqueness', 'Nama barang dobel'));
        $this->assertSame([], $this->masalah($hasil, 'completeness', 'Calon penghuni tanpa email'));
    }

    public function test_conflicting_data_is_detected_under_consistency(): void
    {
        Kamar::factory()->terisi()->create(['kode_kamar' => '105']);
        $sewa = Sewa::factory()->create();
        $sewa->kamar->update(['status' => StatusKamar::Kosong]);
        Barang::factory()->create(['nama_barang' => 'Tisu toilet', 'stok' => 10]);
        DaftarTunggu::factory()->create(['posisi' => 1]);
        DaftarTunggu::factory()->create(['posisi' => 1]);

        $hasil = $this->hasil();

        $this->assertSame(['Kamar 105'], $this->masalah($hasil, 'consistency', 'Kamar berstatus terisi tanpa sewa aktif'));
        $this->assertCount(1, $this->masalah($hasil, 'consistency', 'Sewa aktif di kamar berstatus kosong'));
        $this->assertStringStartsWith('Tisu toilet: stok tercatat 10', $this->masalah($hasil, 'consistency', 'Stok barang tidak sama')[0]);
        $this->assertCount(2, $this->masalah($hasil, 'consistency', 'Posisi antrean daftar tunggu dobel'));
    }

    public function test_outdated_status_is_detected_under_timeliness(): void
    {
        Tagihan::factory()->create(['jatuh_tempo' => today()->subDays(2), 'status' => StatusTagihan::BelumBayar]);
        Tagihan::factory()->create(['jatuh_tempo' => today()->subDays(2), 'status' => StatusTagihan::Terlambat]);
        Tagihan::factory()->create(['jatuh_tempo' => today()->addDays(5), 'status' => StatusTagihan::BelumBayar]);
        DaftarTunggu::factory()->create(['posisi' => 1, 'status' => StatusAntrean::Ditawarkan, 'ditawarkan_pada' => now()->subDays(4)]);
        DaftarTunggu::factory()->create(['posisi' => 2, 'status' => StatusAntrean::Ditawarkan, 'ditawarkan_pada' => now()->subDay()]);

        $hasil = $this->hasil();

        $this->assertCount(1, $this->masalah($hasil, 'timeliness', 'Tagihan lewat jatuh tempo'));
        $this->assertCount(1, $this->masalah($hasil, 'timeliness', 'Antrean berstatus ditawarkan lebih dari 3 hari'));
        $this->assertSame([], $this->masalah($hasil, 'consistency', 'Posisi antrean daftar tunggu dobel'));
    }

    public function test_manager_can_export_result_to_excel(): void
    {
        $this->freezeTime();
        Excel::fake();
        CalonPenghuni::factory()->create(['email' => null]);

        $this->actingAs($this->manager)->get(route('admin.kualitas-data.excel'))->assertOk();

        Excel::assertDownloaded('kualitas-data-renatha-'.now()->format('Ymd-Hi').'.xlsx', function (KualitasDataExport $export) {
            $sheets = $export->sheets();

            return count($sheets) === 3 && count($sheets[2]->array()) === 1;
        });
    }
}
