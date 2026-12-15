<?php

namespace App\Policies;

use App\Models\Tagihan;
use App\Models\User;

class TagihanPolicy
{
    /** Pengelola melihat semua tagihan; penyewa hanya tagihan sewanya sendiri. */
    public function view(User $user, Tagihan $tagihan): bool
    {
        if ($user->isPengelola()) {
            return true;
        }

        return $user->isPenyewa() && $tagihan->sewa?->penghuni?->user_id === $user->id;
    }

    /** UC09: hanya penyewa pemilik tagihan, dan tagihan masih bisa dibayar. */
    public function bayar(User $user, Tagihan $tagihan): bool
    {
        return $user->isPenyewa() && $this->view($user, $tagihan) && $tagihan->bisaDibayar();
    }
}
