<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Notifikasi di dalam sistem (tabel notifikasi). Tanpa gateway WA/SMS (di luar scope).
 */
class NotifikasiService
{
    /** @param  User|iterable<User>  $penerima */
    public function kirim(User|iterable $penerima, string $judul, string $pesan, string $jenis, ?string $tautan = null): void
    {
        $daftar = $penerima instanceof User ? [$penerima] : $penerima;

        foreach ($daftar as $user) {
            Notifikasi::create([
                'user_id' => $user->id,
                'judul' => $judul,
                'pesan' => $pesan,
                'jenis' => $jenis,
                'tautan' => $tautan,
            ]);
        }
    }

    public function keRole(Role $role, string $judul, string $pesan, string $jenis, ?string $tautan = null): void
    {
        $this->kirim($this->penggunaAktif($role), $judul, $pesan, $jenis, $tautan);
    }

    public function kePengelola(string $judul, string $pesan, string $jenis, ?string $tautan = null): void
    {
        $this->kirim(
            $this->penggunaAktif(Role::Pemilik)->merge($this->penggunaAktif(Role::Penjaga)),
            $judul, $pesan, $jenis, $tautan,
        );
    }

    /** @return Collection<int, User> */
    private function penggunaAktif(Role $role): Collection
    {
        return User::query()->where('role', $role)->where('status_aktif', true)->get();
    }
}
