<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * UC43 Export Laporan (Excel): ringkasan, pembayaran, tagihan, pemakaian stok.
 */
class LaporanExport implements Export, WithMultipleSheets
{
    /** @param  array<string, mixed>  $data  hasil LaporanController::data() */
    public function __construct(private array $data) {}

    /** @return array<int, LembarLaporan> */
    public function sheets(): array
    {
        $d = $this->data;

        return [
            new LembarLaporan('Ringkasan', ['Keterangan', 'Nilai'], [
                ['Periode', tanggal($d['dari']).' s.d. '.tanggal($d['sampai'])],
                ['Pemasukan sewa (Rp)', $d['pembayaran']['pemasukan']],
                ['Tagihan lunas', $d['pembayaran']['lunas'].' dari '.$d['pembayaran']['jumlah_tagihan']],
                ['Tagihan belum bayar', $d['pembayaran']['belum']],
                ['Okupansi saat ini', $d['okupansi']['persen'].'%'],
                ['Kamar terisi / kosong / perbaikan', $d['okupansi']['terisi'].' / '.$d['okupansi']['kosong'].' / '.$d['okupansi']['perbaikan']],
                ['Daftar tunggu', $d['okupansi']['antre'].' orang'],
                ['Barang keluar (unit)', $d['stok']['total']],
                ['Barang masuk (unit)', $d['stok']['masuk']],
            ]),
            new LembarLaporan('Pembayaran', ['Tanggal bayar', 'No. kuitansi', 'Penghuni', 'Kamar', 'Periode', 'Metode', 'Jumlah (Rp)'],
                $d['pembayaran']['pembayaran']->map(fn ($p) => [
                    tanggal($p->tanggal_bayar), $p->no_kuitansi, $p->tagihan->sewa->penghuni->user->nama,
                    $p->tagihan->sewa->kamar->kode_kamar, $p->tagihan->namaPeriode(), $p->metode->label(), (float) $p->jumlah,
                ])->all()),
            new LembarLaporan('Tagihan', ['Periode', 'Kamar', 'Penghuni', 'Jatuh tempo', 'Jumlah (Rp)', 'Status'],
                $d['pembayaran']['tagihan']->map(fn ($t) => [
                    $t->namaPeriode(), $t->sewa->kamar->kode_kamar, $t->sewa->penghuni->user->nama,
                    tanggal($t->jatuh_tempo), (float) $t->jumlah, $t->status->label(),
                ])->all()),
            new LembarLaporan('Pemakaian stok', ['Barang', 'Kategori', 'Keluar', 'Satuan', 'Stok sekarang'],
                $d['stok']['per_barang']->map(fn ($s) => [
                    $s['barang']->nama_barang, $s['barang']->kategori, $s['jumlah'], $s['barang']->satuan, $s['barang']->stok,
                ])->all()),
        ];
    }
}
