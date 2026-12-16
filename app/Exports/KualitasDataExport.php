<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Export hasil cek kualitas data (Excel) untuk evaluasi sebelum/sesudah: ringkasan, per pemeriksaan, data bermasalah.
 */
class KualitasDataExport implements Export, WithMultipleSheets
{
    /** @param  array<string, mixed>  $hasil  hasil KualitasDataService::periksa() */
    public function __construct(private array $hasil) {}

    /** @return array<int, LembarLaporan> */
    public function sheets(): array
    {
        $h = $this->hasil;
        $dimensi = collect($h['dimensi']);

        return [
            new LembarLaporan('Ringkasan', ['Dimensi', 'Total data', 'Valid', 'Bermasalah', 'Skor (%)'], [
                ...$dimensi->map(fn ($d) => [$d['nama'], $d['total'], $d['total'] - $d['bermasalah'], $d['bermasalah'], $d['skor']])->all(),
                ['Skor total', $h['total'], $h['valid'], $h['bermasalah'], $h['skor']],
                [],
                ['Waktu pemeriksaan', tanggal($h['diperiksa_pada'], 'j F Y, H.i').' WIB'],
            ]),
            new LembarLaporan('Per pemeriksaan', ['Dimensi', 'Pemeriksaan', 'Total data', 'Bermasalah', 'Skor (%)'],
                $dimensi->flatMap(fn ($d) => collect($d['pemeriksaan'])->map(fn ($p) => [
                    $d['nama'], $p['judul'], $p['total'], count($p['masalah']), $p['skor'],
                ]))->all()),
            new LembarLaporan('Data bermasalah', ['Dimensi', 'Pemeriksaan', 'Data'],
                $dimensi->flatMap(fn ($d) => collect($d['pemeriksaan'])->flatMap(fn ($p) => collect($p['masalah'])->map(fn ($m) => [
                    $d['nama'], $p['judul'], $m,
                ])))->all()),
        ];
    }
}
