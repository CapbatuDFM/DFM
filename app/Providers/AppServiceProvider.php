<?php

namespace App\Providers;

use App\Enums\StatusAntrean;
use App\Enums\StatusCalon;
use App\Enums\StatusKebersihan;
use App\Enums\StatusLaporan;
use App\Enums\StatusPembayaran;
use App\Enums\StatusVerifikasiDp;
use App\Models\Barang;
use App\Models\CalonPenghuni;
use App\Models\DaftarTunggu;
use App\Models\LaporanKerusakan;
use App\Models\Pembayaran;
use App\Models\PembayaranDp;
use App\Models\PermintaanKebersihan;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        /** Aksi khusus manager (verifikasi keuangan, laporan, reset sandi penjaga). */
        Gate::define('manager', fn (User $user): bool => $user->isManager());

        /** Manager & penjaga (generalisasi aktor). */
        Gate::define('pengelola', fn (User $user): bool => $user->isPengelola());

        RateLimiter::for('publik', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));

        View::composer('components.layouts.admin', function ($view): void {
            $view->with('badgeMenu', $this->badgeMenuAdmin());
        });

        View::composer(['components.layouts.penyewa', 'components.layouts.admin'], function ($view): void {
            $view->with('jumlahNotifikasi', auth()->user()?->notifikasi()->belumDibaca()->count() ?? 0);
        });
    }

    /**
     * Angka oranye di sidebar admin (hal yang perlu ditindaklanjuti).
     *
     * @return array<string, int>
     */
    private function badgeMenuAdmin(): array
    {
        return [
            'daftar-tunggu' => DaftarTunggu::query()->whereIn('status', [StatusAntrean::Menunggu, StatusAntrean::Ditawarkan])->count(),
            'pembayaran' => Pembayaran::query()->where('status_verifikasi', StatusPembayaran::Menunggu)->count(),
            'inventaris' => Barang::query()->menipis()->count(),
            'laporan-kerusakan' => LaporanKerusakan::query()->where('status', StatusLaporan::Baru)->count(),
            'calon-penghuni' => CalonPenghuni::query()->where('status', StatusCalon::Daftar)->count()
                + PembayaranDp::query()->where('status_verifikasi', StatusVerifikasiDp::Menunggu)->count(),
            'kebersihan' => PermintaanKebersihan::query()->where('status', StatusKebersihan::Diminta)->count(),
        ];
    }
}
