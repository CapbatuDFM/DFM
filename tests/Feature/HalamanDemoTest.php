<?php

namespace Tests\Feature;

use App\Models\Penghuni;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Smoke test: semua halaman terbuka tanpa error dengan data demo seeder.
 */
class HalamanDemoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    /** @return array<string, array{string}> */
    public static function halamanAdmin(): array
    {
        return collect([
            'admin.dashboard', 'admin.kamar.index', 'admin.penghuni.index', 'admin.daftar-tunggu.index',
            'admin.pembayaran.index', 'admin.inventaris.index', 'admin.inventaris.riwayat', 'admin.laporan-kerusakan.index',
            'admin.calon-penghuni.index', 'admin.kebersihan.index', 'admin.notifikasi', 'admin.akun',
        ])->mapWithKeys(fn ($r) => [$r => [$r]])->all();
    }

    #[DataProvider('halamanAdmin')]
    public function test_admin_page_renders_for_manager_and_penjaga(string $route): void
    {
        foreach (['manager@renatha.id', 'penjaga@renatha.id'] as $email) {
            $this->actingAs(User::query()->where('email', $email)->firstOrFail())
                ->get(route($route))
                ->assertOk();
        }
    }

    public function test_resident_detail_and_tabs_render(): void
    {
        $manager = User::query()->where('email', 'manager@renatha.id')->firstOrFail();

        foreach (Penghuni::all() as $penghuni) {
            $this->actingAs($manager)->get(route('admin.penghuni.show', $penghuni))->assertOk();
        }

        foreach (['calon', 'riwayat'] as $tab) {
            $this->actingAs($manager)->get(route('admin.penghuni.index', ['tab' => $tab]))->assertOk();
        }

        $this->actingAs($manager)->get(route('admin.calon-penghuni.index', ['tab' => 'selesai']))->assertOk();
        $this->actingAs($manager)->get(route('admin.laporan-kerusakan.index', ['tab' => 'selesai']))->assertOk();
        $this->actingAs($manager)->get(route('admin.laporan.index', ['dari' => now()->subMonths(4)->toDateString()]))->assertOk();
        $this->actingAs($manager)->get(route('admin.laporan.pdf', ['dari' => now()->subMonths(4)->toDateString()]))->assertOk();
        $this->actingAs($manager)->get(route('admin.laporan.excel'))->assertOk();
    }

    public function test_tenant_pages_render(): void
    {
        $penyewa = User::query()->where('no_hp', '081233011043')->firstOrFail();
        $tagihan = $penyewa->penghuni->sewaAktif->tagihan()->with('pembayaranDisetujui')->get();

        foreach (['penyewa.beranda', 'penyewa.tagihan', 'penyewa.riwayat', 'penyewa.kamar', 'penyewa.lapor', 'penyewa.kebersihan', 'penyewa.profil', 'penyewa.notifikasi'] as $halaman) {
            $this->actingAs($penyewa)->get(route($halaman))->assertOk();
        }

        foreach ($penyewa->penghuni->laporanKerusakan as $laporan) {
            $this->actingAs($penyewa)->get(route('penyewa.laporan.show', $laporan))->assertOk();
        }

        foreach ($tagihan as $t) {
            $this->actingAs($penyewa)->get(route('penyewa.tagihan.status', $t))->assertOk();

            if ($t->pembayaranDisetujui) {
                $this->actingAs($penyewa)->get(route('penyewa.kuitansi', $t->pembayaranDisetujui))->assertOk();
            }
        }

        $manager = User::query()->where('email', 'manager@renatha.id')->firstOrFail();
        foreach ($tagihan->pluck('periode') as $periode) {
            $this->actingAs($manager)->get(route('admin.pembayaran.index', ['periode' => $periode]))->assertOk();
        }
    }

    public function test_public_pages_render(): void
    {
        $this->get(route('beranda'))->assertOk()->assertSee('pilih kamar')->assertSee('Kamar Size L');
        $this->get(route('daftar'))->assertOk();
        $this->get(route('cek-status'))->assertOk();
    }
}
