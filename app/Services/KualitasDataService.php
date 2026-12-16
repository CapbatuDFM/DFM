<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Enums\StatusAntrean;
use App\Enums\StatusKamar;
use App\Enums\StatusSewa;
use App\Enums\StatusTagihan;
use App\Models\Barang;
use App\Models\CalonPenghuni;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Models\Tagihan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Pemeriksaan kualitas data per dimensi (Wang & Strong, 1996):
 * completeness, uniqueness, consistency, timeliness.
 *
 * Skor = data valid / total data × 100. Data yang kosong (total 0) dianggap 100%.
 *
 * @phpstan-type Pemeriksaan array{judul: string, total: int, masalah: list<string>, skor: float}
 * @phpstan-type Dimensi array{kode: string, nama: string, keterangan: string, total: int, bermasalah: int, skor: float, pemeriksaan: list<Pemeriksaan>}
 */
class KualitasDataService
{
    /** Batas hari antrean boleh berstatus "ditawarkan" sebelum dianggap basi. */
    public const BATAS_HARI_TAWARAN = 3;

    /**
     * @return array{dimensi: list<Dimensi>, total: int, valid: int, bermasalah: int, skor: float, diperiksa_pada: Carbon}
     */
    public function periksa(): array
    {
        $dimensi = [
            $this->dimensi('completeness', 'Completeness (kelengkapan)', 'Field penting tidak boleh kosong.', [
                $this->penghuniTidakLengkap(),
                $this->calonTanpaEmail(),
                $this->barangTanpaStokMinimum(),
            ]),
            $this->dimensi('uniqueness', 'Uniqueness (keunikan)', 'Satu entitas tercatat satu kali.', [
                $this->noHpCalonDobel(),
                $this->namaBarangDobel(),
            ]),
            $this->dimensi('consistency', 'Consistency (konsistensi)', 'Data yang saling terkait tidak boleh bertentangan.', [
                $this->kamarTerisiTanpaSewa(),
                $this->sewaAktifDiKamarKosong(),
                $this->stokTidakCocokMutasi(),
                $this->posisiAntreanDobel(),
            ]),
            $this->dimensi('timeliness', 'Timeliness (ketepatan waktu)', 'Status data mengikuti waktu terkini.', [
                $this->tagihanBelumDitandaiTerlambat(),
                $this->tawaranKedaluwarsa(),
            ]),
        ];

        $total = array_sum(array_column($dimensi, 'total'));
        $bermasalah = array_sum(array_column($dimensi, 'bermasalah'));

        return [
            'dimensi' => $dimensi,
            'total' => $total,
            'valid' => $total - $bermasalah,
            'bermasalah' => $bermasalah,
            'skor' => $this->skor($total, $bermasalah),
            'diperiksa_pada' => now(),
        ];
    }

    /**
     * @param  list<Pemeriksaan>  $pemeriksaan
     * @return Dimensi
     */
    private function dimensi(string $kode, string $nama, string $keterangan, array $pemeriksaan): array
    {
        $total = array_sum(array_column($pemeriksaan, 'total'));
        $bermasalah = array_sum(array_map(fn (array $p) => count($p['masalah']), $pemeriksaan));

        return [
            'kode' => $kode,
            'nama' => $nama,
            'keterangan' => $keterangan,
            'total' => $total,
            'bermasalah' => $bermasalah,
            'skor' => $this->skor($total, $bermasalah),
            'pemeriksaan' => $pemeriksaan,
        ];
    }

    public function skor(int $total, int $bermasalah): float
    {
        return $total > 0 ? round(($total - $bermasalah) / $total * 100, 1) : 100.0;
    }

    /**
     * @param  Collection<int, string>  $masalah
     * @return Pemeriksaan
     */
    private function hasil(string $judul, int $total, Collection $masalah): array
    {
        return ['judul' => $judul, 'total' => $total, 'masalah' => $masalah->values()->all(), 'skor' => $this->skor($total, $masalah->count())];
    }

    /* ---------- Completeness ---------- */

    /** @return Pemeriksaan */
    private function penghuniTidakLengkap(): array
    {
        $penghuni = Penghuni::query()->with('user:id,nama')->get();

        $masalah = $penghuni->map(function (Penghuni $p) {
            $kosong = array_keys(array_filter([
                'NIK' => blank($p->nik),
                'alamat asal' => blank($p->alamat_asal),
                'kontak darurat' => blank($p->kontak_darurat) || blank($p->no_darurat),
            ]));

            return $kosong ? $p->user->nama.': '.implode(', ', $kosong).' kosong' : null;
        })->filter();

        return $this->hasil('Penghuni tanpa NIK, alamat asal, atau kontak darurat', $penghuni->count(), $masalah);
    }

    /** @return Pemeriksaan */
    private function calonTanpaEmail(): array
    {
        $calon = CalonPenghuni::query()->get(['id', 'kode_daftar', 'nama', 'email']);

        return $this->hasil(
            'Calon penghuni tanpa email',
            $calon->count(),
            $calon->filter(fn (CalonPenghuni $c) => blank($c->email))->map(fn (CalonPenghuni $c) => "{$c->nama} ({$c->kode_daftar})"),
        );
    }

    /** @return Pemeriksaan */
    private function barangTanpaStokMinimum(): array
    {
        $barang = Barang::query()->get(['id', 'nama_barang', 'stok_minimum']);

        return $this->hasil(
            'Barang dengan stok minimum 0',
            $barang->count(),
            $barang->where('stok_minimum', 0)->map(fn (Barang $b) => $b->nama_barang),
        );
    }

    /* ---------- Uniqueness ---------- */

    /** @return Pemeriksaan */
    private function noHpCalonDobel(): array
    {
        $calon = CalonPenghuni::query()->orderBy('id')->get(['id', 'kode_daftar', 'nama', 'no_hp']);

        $masalah = $calon->groupBy('no_hp')
            ->filter(fn (Collection $grup) => $grup->count() > 1)
            ->flatMap(fn (Collection $grup, string $noHp) => $grup->map(
                fn (CalonPenghuni $c) => "{$c->nama} ({$c->kode_daftar}) memakai No. HP ".format_hp($noHp).' yang sama dengan '.($grup->count() - 1).' calon lain',
            ));

        return $this->hasil('No. HP calon penghuni dobel', $calon->count(), $masalah);
    }

    /** @return Pemeriksaan */
    private function namaBarangDobel(): array
    {
        $barang = Barang::query()->orderBy('id')->get(['id', 'nama_barang']);

        $masalah = $barang->groupBy(fn (Barang $b) => mb_strtolower(trim($b->nama_barang)))
            ->filter(fn (Collection $grup) => $grup->count() > 1)
            ->flatMap(fn (Collection $grup) => $grup->map(
                fn (Barang $b) => "\"{$b->nama_barang}\" sama dengan ".$grup->reject(fn (Barang $lain) => $lain->is($b))->map(fn (Barang $lain) => "\"{$lain->nama_barang}\"")->join(', '),
            ));

        return $this->hasil('Nama barang dobel (tanpa membedakan huruf besar/kecil)', $barang->count(), $masalah);
    }

    /* ---------- Consistency ---------- */

    /** @return Pemeriksaan */
    private function kamarTerisiTanpaSewa(): array
    {
        $kamar = Kamar::query()->withExists(['sewa as punya_sewa_aktif' => fn ($q) => $q->where('status', StatusSewa::Aktif)])->get();

        return $this->hasil(
            'Kamar berstatus terisi tanpa sewa aktif',
            $kamar->count(),
            $kamar->filter(fn (Kamar $k) => $k->status === StatusKamar::Terisi && ! $k->punya_sewa_aktif)
                ->map(fn (Kamar $k) => "Kamar {$k->kode_kamar}"),
        );
    }

    /** @return Pemeriksaan */
    private function sewaAktifDiKamarKosong(): array
    {
        $sewa = Sewa::query()->aktif()->with(['kamar', 'penghuni.user:id,nama'])->get();

        return $this->hasil(
            'Sewa aktif di kamar berstatus kosong',
            $sewa->count(),
            $sewa->filter(fn (Sewa $s) => $s->kamar->status === StatusKamar::Kosong)
                ->map(fn (Sewa $s) => "Kamar {$s->kamar->kode_kamar} kosong, tetapi {$s->penghuni->user->nama} masih punya sewa aktif"),
        );
    }

    /** @return Pemeriksaan */
    private function stokTidakCocokMutasi(): array
    {
        $barang = Barang::query()
            ->withSum(['transaksi as total_masuk' => fn ($q) => $q->where('jenis', JenisTransaksi::Masuk)], 'jumlah')
            ->withSum(['transaksi as total_keluar' => fn ($q) => $q->where('jenis', JenisTransaksi::Keluar)], 'jumlah')
            ->get();

        $masalah = $barang->map(function (Barang $b) {
            $hitungan = (int) $b->total_masuk - (int) $b->total_keluar;

            return $b->stok !== $hitungan
                ? "{$b->nama_barang}: stok tercatat {$b->stok}, hasil mutasi (masuk {$b->total_masuk} − keluar {$b->total_keluar}) = {$hitungan}"
                : null;
        })->filter();

        return $this->hasil('Stok barang tidak sama dengan total masuk − total keluar', $barang->count(), $masalah);
    }

    /** @return Pemeriksaan */
    private function posisiAntreanDobel(): array
    {
        $antrean = DaftarTunggu::query()->berjalan()->with('calonPenghuni:id,nama,kode_daftar')->get();

        $masalah = $antrean->sortBy('posisi')->groupBy('posisi')
            ->filter(fn (Collection $grup) => $grup->count() > 1)
            ->flatMap(fn (Collection $grup, int $posisi) => $grup->map(
                fn (DaftarTunggu $d) => "Posisi #{$posisi} dipakai {$d->calonPenghuni->nama} ({$d->calonPenghuni->kode_daftar}) dan ".($grup->count() - 1).' antrean lain',
            ));

        return $this->hasil('Posisi antrean daftar tunggu dobel', $antrean->count(), $masalah);
    }

    /* ---------- Timeliness ---------- */

    /** @return Pemeriksaan */
    private function tagihanBelumDitandaiTerlambat(): array
    {
        $tagihan = Tagihan::query()
            ->whereIn('status', [StatusTagihan::BelumBayar, StatusTagihan::Terlambat])
            ->with(['sewa.kamar', 'sewa.penghuni.user:id,nama'])
            ->get();

        return $this->hasil(
            'Tagihan lewat jatuh tempo tetapi belum ditandai terlambat',
            $tagihan->count(),
            $tagihan->filter(fn (Tagihan $t) => $t->status === StatusTagihan::BelumBayar && $t->jatuh_tempo->lt(today()))
                ->map(fn (Tagihan $t) => "{$t->namaPeriode()} kamar {$t->sewa->kamar->kode_kamar} ({$t->sewa->penghuni->user->nama}), jatuh tempo ".tanggal($t->jatuh_tempo)),
        );
    }

    /** @return Pemeriksaan */
    private function tawaranKedaluwarsa(): array
    {
        $antrean = DaftarTunggu::query()->berjalan()->with('calonPenghuni:id,nama,kode_daftar')->get();
        $batas = now()->subDays(self::BATAS_HARI_TAWARAN);

        return $this->hasil(
            'Antrean berstatus ditawarkan lebih dari '.self::BATAS_HARI_TAWARAN.' hari',
            $antrean->count(),
            $antrean->filter(fn (DaftarTunggu $d) => $d->status === StatusAntrean::Ditawarkan && $d->ditawarkan_pada?->lt($batas))
                ->map(fn (DaftarTunggu $d) => "{$d->calonPenghuni->nama} ({$d->calonPenghuni->kode_daftar}) ditawari kamar sejak ".tanggal($d->ditawarkan_pada)),
        );
    }
}
