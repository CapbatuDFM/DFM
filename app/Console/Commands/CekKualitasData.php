<?php

namespace App\Console\Commands;

use App\Services\KualitasDataService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Alat evaluasi pengembang (tidak ada di UI): skor kualitas data per dimensi Wang & Strong (1996).
 * Tambahkan -v untuk melihat rincian per pemeriksaan.
 */
#[Signature('data:cek-kualitas {--export= : Simpan hasil ke file CSV, mis. storage/app/kualitas-data.csv}')]
#[Description('Hitung skor kualitas data (completeness, uniqueness, consistency, timeliness)')]
class CekKualitasData extends Command
{
    public function handle(KualitasDataService $service): int
    {
        $hasil = $service->periksa();
        $judul = ['Dimensi', 'Data valid', 'Total data', 'Persentase'];
        $baris = [
            ...array_map(fn (array $d) => [$d['nama'], $d['valid'], $d['total'], $this->persen($d['persen'])], $hasil['dimensi']),
            ['Total', $hasil['valid'], $hasil['total'], $this->persen($hasil['persen'])],
        ];

        $this->table($judul, $baris);

        if ($this->output->isVerbose()) {
            $this->table(['Dimensi', 'Pemeriksaan', 'Bermasalah', 'Total data'], collect($hasil['dimensi'])->flatMap(
                fn (array $d) => array_map(fn (array $p) => [$d['nama'], $p['judul'], $p['bermasalah'], $p['total']], $d['pemeriksaan']),
            )->all());
        }

        if ($path = $this->option('export')) {
            $this->simpanCsv($path, $judul, $baris);
        }

        return self::SUCCESS;
    }

    private function persen(float $persen): string
    {
        return number_format($persen, 1).'%';
    }

    /**
     * @param  list<string>  $judul
     * @param  list<list<string|int>>  $baris
     */
    private function simpanCsv(string $path, array $judul, array $baris): void
    {
        $path = preg_match('/^([a-zA-Z]:)?[\\\\\/]/', $path) ? $path : base_path($path);
        File::ensureDirectoryExists(dirname($path));

        $berkas = fopen($path, 'w');
        foreach ([$judul, ...$baris] as $isi) {
            fputcsv($berkas, $isi, escape: '');
        }
        fclose($berkas);

        $this->info("Hasil disimpan ke {$path}");
    }
}
