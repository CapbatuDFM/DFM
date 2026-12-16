<?php

namespace Tests\Feature;

use App\Enums\JenisTransaksi;
use App\Enums\StatusTagihan;
use App\Models\Barang;
use App\Models\CalonPenghuni;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\TransaksiBarang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CekKualitasDataCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_prints_valid_total_and_percentage_per_dimension(): void
    {
        // Completeness: 1 penghuni tanpa NIK dari 2, 1 calon tanpa email dari 2, 1 barang minimum 0 dari 2 → 3/6 valid.
        Sewa::factory()->create(['penghuni_id' => Penghuni::factory()->create(['nik' => '3273011204990011'])]);
        Penghuni::factory()->create(['nik' => null]);
        CalonPenghuni::factory()->create(['no_hp' => '081211112222', 'email' => 'a@contoh.id']);
        CalonPenghuni::factory()->create(['no_hp' => '081211112222', 'email' => null]);
        $pencatat = User::factory()->penjaga()->create();
        foreach ([['Gas LPG 3 kg', 2], ['Tisu toilet', 0]] as [$nama, $minimum]) {
            $barang = Barang::factory()->create(['nama_barang' => $nama, 'stok' => 4, 'stok_minimum' => $minimum]);
            TransaksiBarang::create(['barang_id' => $barang->id, 'jenis' => JenisTransaksi::Masuk, 'jumlah' => 4, 'tanggal' => today(), 'dicatat_oleh' => $pencatat->id]);
        }
        // Consistency: 1 kamar terisi tanpa sewa (kamar total 2, sewa aktif 1, barang 2, antrean 0) → 4/5 valid.
        Kamar::factory()->terisi()->create();
        // Timeliness: tagihan belum bayar lewat jatuh tempo, 1 dari 1 → 0/1 valid.
        Tagihan::factory()->create(['sewa_id' => Sewa::query()->value('id'), 'jatuh_tempo' => today()->subDay(), 'status' => StatusTagihan::BelumBayar]);

        $this->artisan('data:cek-kualitas')
            ->expectsTable(['Dimensi', 'Data valid', 'Total data', 'Persentase'], [
                ['Completeness', 3, 6, '50.0%'],
                ['Uniqueness', 2, 4, '50.0%'],
                ['Consistency', 4, 5, '80.0%'],
                ['Timeliness', 0, 1, '0.0%'],
                ['Total', 9, 16, '56.3%'],
            ])
            ->assertSuccessful();
    }

    public function test_export_option_writes_csv(): void
    {
        $path = storage_path('framework/testing/kualitas-data.csv');
        @unlink($path);

        $this->artisan('data:cek-kualitas', ['--export' => $path])->assertSuccessful();

        $baris = array_map('str_getcsv', file($path, FILE_IGNORE_NEW_LINES));
        $this->assertSame(['Dimensi', 'Data valid', 'Total data', 'Persentase'], $baris[0]);
        $this->assertSame(['Total', '0', '0', '100.0%'], $baris[5]);

        unlink($path);
    }
}
