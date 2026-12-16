<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Foto utama landing page (hero dan tampak depan) yang diunggah manager.
 * Disimpan di disk public folder "landing" tanpa tabel; jika belum ada, pakai foto bawaan.
 */
class FotoLanding
{
    /** @var array<string, string> slot => label */
    public const SLOT = ['hero' => 'Foto utama (atas)', 'depan' => 'Foto tampak depan'];

    private const BAWAAN = 'images/gedung.jpg';

    public static function url(string $slot): string
    {
        $path = self::path($slot);

        return $path ? Storage::disk('public')->url($path) : asset(self::BAWAAN);
    }

    public static function sudahDiunggah(string $slot): bool
    {
        return self::path($slot) !== null;
    }

    public static function simpan(string $slot, UploadedFile $foto): void
    {
        self::hapus($slot);
        $foto->storeAs('landing', $slot.'-'.now()->format('YmdHis').'.'.$foto->extension(), 'public');
    }

    public static function hapus(string $slot): void
    {
        foreach (self::semua($slot) as $path) {
            Storage::disk('public')->delete($path);
        }
    }

    private static function path(string $slot): ?string
    {
        return collect(self::semua($slot))->sort()->last();
    }

    /** @return list<string> */
    private static function semua(string $slot): array
    {
        return array_values(array_filter(
            Storage::disk('public')->files('landing'),
            fn (string $path) => str_starts_with(basename($path), $slot.'-'),
        ));
    }
}
