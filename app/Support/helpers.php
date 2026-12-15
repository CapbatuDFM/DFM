<?php

use Illuminate\Support\Carbon;

if (! function_exists('rupiah')) {
    /** Format Rupiah sesuai desain: "Rp2.000.000". */
    function rupiah(int|float|string|null $nilai): string
    {
        return 'Rp'.number_format((float) $nilai, 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    /** Tanggal Indonesia, default "8 Desember 2026". */
    function tanggal(mixed $tanggal, string $format = 'j F Y'): string
    {
        if (blank($tanggal)) {
            return '-';
        }

        return Carbon::parse($tanggal)->locale('id')->translatedFormat($format);
    }
}

if (! function_exists('tanggal_pendek')) {
    /** "8 Des 2026" */
    function tanggal_pendek(mixed $tanggal): string
    {
        return tanggal($tanggal, 'j M Y');
    }
}

if (! function_exists('wa_link')) {
    /** Tautan wa.me dari nomor HP Indonesia (08xx → 628xx). */
    function wa_link(?string $noHp, string $pesan = ''): string
    {
        $nomor = preg_replace('/\D+/', '', (string) $noHp);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        }

        return 'https://wa.me/'.$nomor.($pesan !== '' ? '?text='.rawurlencode($pesan) : '');
    }
}

if (! function_exists('placeholder')) {
    /** True jika nilai config masih berupa placeholder "[...]" atau kosong. */
    function placeholder(mixed $nilai): bool
    {
        return blank($nilai) || (is_string($nilai) && str_starts_with($nilai, '['));
    }
}

if (! function_exists('format_hp')) {
    /** "081233011043" → "0812-3301-1043" */
    function format_hp(?string $noHp): string
    {
        $angka = preg_replace('/\D+/', '', (string) $noHp);

        if ($angka === '') {
            return '-';
        }

        return implode('-', array_filter([substr($angka, 0, 4), substr($angka, 4, 4), substr($angka, 8)]));
    }
}
