<?php

namespace Tests\Feature\Admin;

use App\Enums\JenisTransaksi;
use App\Enums\MetodeBayar;
use App\Enums\StatusKamar;
use App\Enums\StatusPembayaran;
use App\Enums\StatusTagihan;
use App\Models\Barang;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\TransaksiBarang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manager = User::factory()->manager()->create();
    }

    private function pembayaranLunas(int $jumlah, string $tanggal): Pembayaran
    {
        return Pembayaran::factory()->create([
            'tagihan_id' => Tagihan::factory()->status(StatusTagihan::Lunas)->create(['jumlah' => $jumlah, 'periode' => substr($tanggal, 0, 7)])->id,
            'jumlah' => $jumlah,
            'tanggal_bayar' => $tanggal,
            'metode' => MetodeBayar::Transfer,
            'status_verifikasi' => StatusPembayaran::Disetujui,
            'no_kuitansi' => 'KW-'.fake()->unique()->numerify('######-####'),
        ]);
    }

    public function test_report_sums_payments_and_stock_usage_within_period_only(): void
    {
        $this->pembayaranLunas(2000000, now()->startOfMonth()->addDays(2)->toDateString());
        $this->pembayaranLunas(2500000, now()->startOfMonth()->addDays(4)->toDateString());
        $this->pembayaranLunas(9000000, now()->subMonths(2)->toDateString());
        Tagihan::factory()->create(['periode' => now()->format('Y-m')]);

        $gas = Barang::factory()->create(['nama_barang' => 'Gas LPG 3 kg']);
        TransaksiBarang::create(['barang_id' => $gas->id, 'jenis' => JenisTransaksi::Keluar, 'jumlah' => 4, 'tanggal' => now()->startOfMonth()]);
        TransaksiBarang::create(['barang_id' => $gas->id, 'jenis' => JenisTransaksi::Keluar, 'jumlah' => 9, 'tanggal' => now()->subMonths(2)]);

        $this->actingAs($this->manager)
            ->get(route('admin.laporan.index', ['dari' => now()->startOfMonth()->toDateString(), 'sampai' => now()->endOfMonth()->toDateString()]))
            ->assertOk()
            ->assertSee('Rp 4.500.000')
            ->assertSee('2 dari 3 tagihan lunas')
            ->assertSee('4 unit keluar')
            ->assertSee('Terbanyak: Gas LPG 3 kg');
    }

    public function test_report_exports_pdf_and_excel(): void
    {
        $this->pembayaranLunas(2000000, now()->toDateString());

        $this->actingAs($this->manager)->get(route('admin.laporan.pdf'))
            ->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->actingAs($this->manager)->get(route('admin.laporan.excel'))
            ->assertOk()->assertDownload('laporan-renatha-'.now()->startOfMonth()->format('Ymd').'-'.now()->endOfMonth()->format('Ymd').'.xlsx');
    }

    public function test_penjaga_cannot_open_or_export_report(): void
    {
        $penjaga = User::factory()->penjaga()->create();

        foreach (['admin.laporan.index', 'admin.laporan.pdf', 'admin.laporan.excel'] as $route) {
            $this->actingAs($penjaga)->get(route($route))->assertForbidden();
        }
    }

    public function test_dashboard_shows_occupancy_and_actions(): void
    {
        Kamar::factory()->count(2)->terisi()->create();
        Kamar::factory()->create(['kode_kamar' => '204', 'status' => StatusKamar::Kosong]);
        Pembayaran::factory()->create();
        Barang::factory()->create(['stok' => 1, 'stok_minimum' => 3]);

        $this->actingAs(User::factory()->penjaga()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pemasukan sewa '.now()->year)
            ->assertSee('1 bukti transfer')
            ->assertSee('1 barang');
    }

    private function transaksi(Barang $barang, JenisTransaksi $jenis, int $jumlah, string $tanggal): void
    {
        TransaksiBarang::create([
            'barang_id' => $barang->id, 'jenis' => $jenis, 'jumlah' => $jumlah, 'tanggal' => $tanggal, 'dicatat_oleh' => $this->manager->id,
        ]);
    }

    public function test_monthly_stock_usage_chart_counts_outgoing_items_per_month(): void
    {
        $gas = Barang::factory()->create(['nama_barang' => 'Gas LPG 3 kg', 'satuan' => 'tabung']);
        $sabun = Barang::factory()->create(['nama_barang' => 'Sabun cuci piring']);
        $this->transaksi($gas, JenisTransaksi::Keluar, 2, '2026-01-05');
        $this->transaksi($gas, JenisTransaksi::Keluar, 3, '2026-01-20');
        $this->transaksi($sabun, JenisTransaksi::Keluar, 4, '2026-03-10');
        $this->transaksi($gas, JenisTransaksi::Masuk, 10, '2026-03-01');
        $this->transaksi($gas, JenisTransaksi::Keluar, 7, '2025-12-31');

        $harapan = array_fill(1, 12, 0);
        $harapan[1] = 5;
        $harapan[3] = 4;

        $this->actingAs($this->manager)
            ->get(route('admin.laporan.index', ['tahun' => 2026]))
            ->assertOk()
            ->assertViewHas('stokBulanan', $harapan)
            ->assertSee('data-grafik-stok', false)
            ->assertSee('Pemakaian stok per bulan 2026');

        $hanyaGas = array_fill(1, 12, 0);
        $hanyaGas[1] = 5;

        $this->actingAs($this->manager)
            ->get(route('admin.laporan.index', ['tahun' => 2026, 'barang' => $gas->id]))
            ->assertOk()
            ->assertViewHas('stokBulanan', $hanyaGas)
            ->assertSee('5 tabung keluar setahun');
    }

    public function test_monthly_stock_chart_rejects_unknown_item(): void
    {
        $this->actingAs($this->manager)
            ->get(route('admin.laporan.index', ['barang' => 999]))
            ->assertSessionHasErrors('barang');
    }
}
