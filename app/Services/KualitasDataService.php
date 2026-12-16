<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Enums\StatusAntrean;
use App\Enums\StatusKamar;
use App\Enums\StatusTagihan;
use App\Models\Barang;
use App\Models\CalonPenghuni;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Models\Tagihan;
use Illuminate\Support\Collection;

/**
 * Pemeriksaan kualitas data per dimensi (Wang & Strong, 1996): completeness, uniqueness,
 * consistency, timeliness.
 *
 * - periksa(): skor lengkap untuk evaluasi pengembang (command data:cek-kualitas, tidak ada di UI).
 * - Method publik lain: data yang tidak konsisten, dipakai daftar "Perlu tindakan" di dashboard.
 *
 * @phpstan-type Pemeriksaan array{judul: string, total: int, bermasalah: int}
 * @phpstan-type Dimensi array{nama: string, total: int, valid: int, persen: float, pemeriksaan: list<Pemeriksaan>}
 */
class KualitasDataService
{
    /** Batas hari antrean boleh berstatus "ditawarkan" sebelum dianggap basi. */
    public const BATAS_HARI_TAWARAN = 3;

    /**
     * Skor = data valid / total data × 100. Total 0 dianggap 100%.
     *
     * @return array{dimensi: list<Dimensi>, total: int, valid: int, persen: float}
     */
    public function periksa(): array
    {
        $penghuni = Penghuni::query()->get();
        $calon = CalonPenghuni::query()->get(['id', 'no_hp', 'email']);
        $barang = Barang::query()->get(['id', 'nama_barang', 'stok_minimum']);
        $antrean = DaftarTunggu::query()->berjalan()->get();

        $dimensi = [
            $this->dimensi('Completeness', [
                $this->pemeriksaan('Penghuni tanpa NIK, alamat asal, atau kontak darurat', $penghuni->count(), $penghuni->filter(
                    fn (Penghuni $p) => blank($p->nik) || blank($p->alamat_asal) || blank($p->kontak_darurat) || blank($p->no_darurat),
                )->count()),
                $this->pemeriksaan('Calon penghuni tanpa email', $calon->count(), $calon->filter(fn (CalonPenghuni $c) => blank($c->email))->count()),
                $this->pemeriksaan('Barang dengan stok minimum 0', $barang->count(), $barang->where('stok_minimum', 0)->count()),
            ]),
            $this->dimensi('Uniqueness', [
                $this->pemeriksaan('No. HP calon penghuni dobel', $calon->count(), $this->jumlahDobel($calon->pluck('no_hp'))),
                $this->pemeriksaan('Nama barang dobel (huruf besar/kecil diabaikan)', $barang->count(), $this->jumlahDobel(
                    $barang->map(fn (Barang $b) => mb_strtolower(trim($b->nama_barang))),
                )),
            ]),
            $this->dimensi('Consistency', [
                $this->pemeriksaan('Kamar terisi tanpa sewa aktif', Kamar::query()->count(), $this->kamarTerisiTanpaSewa()->count()),
                $this->pemeriksaan('Sewa aktif di kamar kosong', Sewa::query()->aktif()->count(), $this->sewaAktifDiKamarKosong()->count()),
                $this->pemeriksaan('Stok tidak sama dengan masuk - keluar', $barang->count(), $this->stokTidakCocok()->count()),
                $this->pemeriksaan('Posisi antrean dobel', $antrean->count(), $this->jumlahDobel($antrean->pluck('posisi'))),
            ]),
            $this->dimensi('Timeliness', [
                $this->pemeriksaan(
                    'Tagihan lewat jatuh tempo belum ditandai terlambat',
                    Tagihan::query()->whereIn('status', [StatusTagihan::BelumBayar, StatusTagihan::Terlambat])->count(),
                    $this->tagihanBelumDitandaiTerlambat()->count(),
                ),
                $this->pemeriksaan(
                    'Antrean ditawarkan lebih dari '.self::BATAS_HARI_TAWARAN.' hari',
                    $antrean->count(),
                    $antrean->filter(fn (DaftarTunggu $d) => $d->status === StatusAntrean::Ditawarkan
                        && $d->ditawarkan_pada?->lt(now()->subDays(self::BATAS_HARI_TAWARAN)))->count(),
                ),
            ]),
        ];

        $total = array_sum(array_column($dimensi, 'total'));
        $valid = array_sum(array_column($dimensi, 'valid'));

        return ['dimensi' => $dimensi, 'total' => $total, 'valid' => $valid, 'persen' => $this->persen($valid, $total)];
    }

    /** @return Collection<int, Kamar> */
    public function kamarTerisiTanpaSewa(): Collection
    {
        return Kamar::query()
            ->where('status', StatusKamar::Terisi)
            ->whereDoesntHave('sewa', fn ($q) => $q->aktif())
            ->orderBy('kode_kamar')
            ->get();
    }

    /** @return Collection<int, Sewa> */
    public function sewaAktifDiKamarKosong(): Collection
    {
        return Sewa::query()->aktif()
            ->whereHas('kamar', fn ($q) => $q->where('status', StatusKamar::Kosong))
            ->with(['kamar', 'penghuni.user'])
            ->get();
    }

    /**
     * Barang yang stoknya tidak sama dengan total masuk - total keluar (atribut stok_hitungan ditambahkan).
     *
     * @return Collection<int, Barang>
     */
    public function stokTidakCocok(): Collection
    {
        return Barang::query()
            ->withSum(['transaksi as total_masuk' => fn ($q) => $q->where('jenis', JenisTransaksi::Masuk)], 'jumlah')
            ->withSum(['transaksi as total_keluar' => fn ($q) => $q->where('jenis', JenisTransaksi::Keluar)], 'jumlah')
            ->orderBy('nama_barang')
            ->get()
            ->each(fn (Barang $b) => $b->stok_hitungan = (int) $b->total_masuk - (int) $b->total_keluar)
            ->filter(fn (Barang $b) => $b->stok !== $b->stok_hitungan)
            ->values();
    }

    /**
     * Posisi antrean berjalan yang dipakai lebih dari satu orang.
     *
     * @return Collection<int, int> [posisi => jumlah orang]
     */
    public function posisiAntreanDobel(): Collection
    {
        return DaftarTunggu::query()->berjalan()->pluck('posisi')
            ->countBy()
            ->filter(fn (int $jumlah) => $jumlah > 1)
            ->sortKeys();
    }

    /** @return Collection<int, Tagihan> */
    public function tagihanBelumDitandaiTerlambat(): Collection
    {
        return Tagihan::query()
            ->where('status', StatusTagihan::BelumBayar)
            ->whereDate('jatuh_tempo', '<', today())
            ->orderBy('periode')
            ->get();
    }

    /**
     * @param  list<Pemeriksaan>  $pemeriksaan
     * @return Dimensi
     */
    private function dimensi(string $nama, array $pemeriksaan): array
    {
        $total = array_sum(array_column($pemeriksaan, 'total'));
        $valid = $total - array_sum(array_column($pemeriksaan, 'bermasalah'));

        return ['nama' => $nama, 'total' => $total, 'valid' => $valid, 'persen' => $this->persen($valid, $total), 'pemeriksaan' => $pemeriksaan];
    }

    /** @return Pemeriksaan */
    private function pemeriksaan(string $judul, int $total, int $bermasalah): array
    {
        return ['judul' => $judul, 'total' => $total, 'bermasalah' => $bermasalah];
    }

    /**
     * Jumlah data yang nilainya muncul lebih dari sekali (semua anggota kelompok dobel dihitung).
     *
     * @param  Collection<int, mixed>  $nilai
     */
    private function jumlahDobel(Collection $nilai): int
    {
        return $nilai->countBy()->filter(fn (int $n) => $n > 1)->sum();
    }

    private function persen(int $valid, int $total): float
    {
        return $total > 0 ? round($valid / $total * 100, 1) : 100.0;
    }
}
