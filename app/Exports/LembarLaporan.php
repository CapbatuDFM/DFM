<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

/** Satu lembar (sheet) laporan berisi judul kolom dan baris. */
class LembarLaporan implements FromArray, ShouldAutoSize, WithHeadings, WithTitle
{
    /**
     * @param  list<string>  $judulKolom
     * @param  list<list<mixed>>  $baris
     */
    public function __construct(
        private string $judul,
        private array $judulKolom,
        private array $baris,
    ) {}

    public function array(): array
    {
        return $this->baris;
    }

    public function headings(): array
    {
        return $this->judulKolom;
    }

    public function title(): string
    {
        return $this->judul;
    }
}
