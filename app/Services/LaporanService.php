<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Enums\StatusAntrean;
use App\Enums\StatusKamar;
use App\Enums\StatusKebersihan;
use App\Enums\StatusLaporan;
use App\Enums\StatusPembayaran;
use App\Enums\StatusSewa;
use App\Enums\StatusTagihan;
use App\Models\Barang;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use App\Models\LaporanKerusakan;
use App\Models\Pembayaran;
use App\Models\PermintaanKebersihan;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\TransaksiBarang;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * UC19 Lihat Dashboard dan UC42 Lihat Laporan «extend» UC43 Export Laporan.
 */
class LaporanService
{
    public function __construct(private DaftarTungguService $daftarTunggu, private KualitasDataService $kualitasData) {}

    /** @return array{total: int, terisi: int, kosong: int, ditawarkan: int, perbaikan: int, persen: int, antre: int} */
    public function okupansi(): array
    {
        $status = Kamar::query()->pluck('status');
        $total = $status->count();
        $terisi = $status->filter(fn ($s) => $s === StatusKamar::Terisi)->count();

        return [
            'total' => $total,
            'terisi' => $terisi,
            'kosong' => $status->filter(fn ($s) => $s === StatusKamar::Kosong)->count(),
            'ditawarkan' => $status->filter(fn ($s) => $s === StatusKamar::Ditawarkan)->count(),
            'perbaikan' => $status->filter(fn ($s) => $s === StatusKamar::Perbaikan)->count(),
            'persen' => $total > 0 ? (int) round($terisi / $total * 100) : 0,
            'antre' => DaftarTunggu::query()->whereIn('status', [StatusAntrean::Menunggu, StatusAntrean::Ditawarkan])->count(),
        ];
    }

    /**
     * Pemasukan sewa (pembayaran disetujui) per bulan dalam satu tahun, berdasarkan tanggal bayar.
     *
     * @return array<int, float> [1..12 => rupiah]
     */
    public function pemasukanBulanan(int $tahun): array
    {
        $hasil = array_fill(1, 12, 0.0);

        Pembayaran::query()
            ->where('status_verifikasi', StatusPembayaran::Disetujui)
            ->whereYear('tanggal_bayar', $tahun)
            ->get(['tanggal_bayar', 'jumlah'])
            ->each(function (Pembayaran $p) use (&$hasil) {
                $hasil[$p->tanggal_bayar->month] += (float) $p->jumlah;
            });

        return $hasil;
    }

    /**
     * Hal yang perlu ditindaklanjuti di dashboard, termasuk data yang saling bertentangan
     * (kamar_tanpa_sewa s.d. tagihan_belum_terlambat) supaya bisa segera diperbaiki.
     *
     * @return array{menunggu_verifikasi: int, stok_menipis: int, laporan_baru: int, kebersihan_baru: int, tawaran: Collection<int, Kamar>, antrean_pertama: ?DaftarTunggu, kontrak_habis: Collection<int, Sewa>, kamar_tanpa_sewa: Collection<int, Kamar>, sewa_kamar_kosong: Collection<int, Sewa>, stok_tidak_cocok: Collection<int, Barang>, antrean_dobel: Collection<int, int>, tagihan_belum_terlambat: Collection<int, Tagihan>}
     */
    public function perluTindakan(): array
    {
        $tawaran = $this->daftarTunggu->tawaranTersedia();

        return [
            'menunggu_verifikasi' => Pembayaran::query()->where('status_verifikasi', StatusPembayaran::Menunggu)->count(),
            'stok_menipis' => Barang::query()->menipis()->count(),
            'laporan_baru' => LaporanKerusakan::query()->where('status', StatusLaporan::Baru)->count(),
            'kebersihan_baru' => PermintaanKebersihan::query()->where('status', StatusKebersihan::Diminta)->count(),
            'tawaran' => $tawaran,
            'antrean_pertama' => $tawaran->isNotEmpty() ? DaftarTunggu::query()->find($tawaran->keys()->first()) : null,
            'kontrak_habis' => Sewa::query()->aktif()
                ->whereBetween('tanggal_berakhir', [today(), today()->addDays(7)])
                ->with(['penghuni.user', 'kamar'])
                ->orderBy('tanggal_berakhir')
                ->get(),
            'kamar_tanpa_sewa' => $this->kualitasData->kamarTerisiTanpaSewa(),
            'sewa_kamar_kosong' => $this->kualitasData->sewaAktifDiKamarKosong(),
            'stok_tidak_cocok' => $this->kualitasData->stokTidakCocok(),
            'antrean_dobel' => $this->kualitasData->posisiAntreanDobel(),
            'tagihan_belum_terlambat' => $this->kualitasData->tagihanBelumDitandaiTerlambat(),
        ];
    }

    /**
     * Rekap pembayaran untuk tagihan yang periodenya jatuh dalam rentang tanggal.
     *
     * @return array{pemasukan: float, jumlah_tagihan: int, lunas: int, menunggu: int, belum: int, pembayaran: Collection<int, Pembayaran>, tagihan: Collection<int, Tagihan>}
     */
    public function rekapPembayaran(Carbon $dari, Carbon $sampai): array
    {
        $pembayaran = Pembayaran::query()
            ->where('status_verifikasi', StatusPembayaran::Disetujui)
            ->whereBetween('tanggal_bayar', [$dari->toDateString(), $sampai->toDateString()])
            ->with(['tagihan.sewa.penghuni.user', 'tagihan.sewa.kamar'])
            ->orderBy('tanggal_bayar')
            ->get();

        $tagihan = Tagihan::query()
            ->whereBetween('periode', [$dari->format('Y-m'), $sampai->format('Y-m')])
            ->with(['sewa.penghuni.user', 'sewa.kamar'])
            ->get()
            ->sortBy([['periode', 'asc'], fn ($a, $b) => strcmp($a->sewa->kamar->kode_kamar, $b->sewa->kamar->kode_kamar)])
            ->values();

        return [
            'pemasukan' => (float) $pembayaran->sum('jumlah'),
            'jumlah_tagihan' => $tagihan->count(),
            'lunas' => $tagihan->where('status', StatusTagihan::Lunas)->count(),
            'menunggu' => $tagihan->where('status', StatusTagihan::Menunggu)->count(),
            'belum' => $tagihan->whereIn('status', [StatusTagihan::BelumBayar, StatusTagihan::Terlambat])->count(),
            'pembayaran' => $pembayaran,
            'tagihan' => $tagihan,
        ];
    }

    /**
     * Pemakaian stok (barang keluar) dalam rentang tanggal.
     *
     * @return array{total: int, per_barang: Collection<int, array{barang: Barang, jumlah: int}>, masuk: int}
     */
    public function pemakaianStok(Carbon $dari, Carbon $sampai): array
    {
        $transaksi = TransaksiBarang::query()
            ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
            ->with('barang')
            ->get();

        $keluar = $transaksi->where('jenis', JenisTransaksi::Keluar);

        return [
            'total' => (int) $keluar->sum('jumlah'),
            'masuk' => (int) $transaksi->where('jenis', JenisTransaksi::Masuk)->sum('jumlah'),
            'per_barang' => $keluar->groupBy('barang_id')
                ->map(fn (Collection $t) => ['barang' => $t->first()->barang, 'jumlah' => (int) $t->sum('jumlah')])
                ->sortByDesc('jumlah')
                ->values(),
        ];
    }

    /**
     * Pemakaian stok (jumlah barang keluar) per bulan dalam satu tahun, semua barang atau satu barang.
     *
     * @return array<int, int> [1..12 => unit keluar]
     */
    public function pemakaianStokBulanan(int $tahun, ?int $barangId = null): array
    {
        $hasil = array_fill(1, 12, 0);

        TransaksiBarang::query()
            ->where('jenis', JenisTransaksi::Keluar)
            ->whereYear('tanggal', $tahun)
            ->when($barangId, fn ($q, $id) => $q->where('barang_id', $id))
            ->get(['tanggal', 'jumlah'])
            ->each(function (TransaksiBarang $t) use (&$hasil) {
                $hasil[$t->tanggal->month] += $t->jumlah;
            });

        return $hasil;
    }

    /** Penghuni yang keluar dalam rentang tanggal (untuk rekap okupansi). */
    public function penghuniKeluar(Carbon $dari, Carbon $sampai): int
    {
        return Sewa::query()->where('status', StatusSewa::Selesai)
            ->whereBetween('tanggal_keluar', [$dari->toDateString(), $sampai->toDateString()])
            ->count();
    }
}
