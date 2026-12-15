<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

/**
 * UC03 Lupa Kata Sandi untuk penyewa: diarahkan minta reset ke penjaga (via WhatsApp).
 * Pemilik memakai reset lewat email (PasswordResetLinkController).
 */
class LupaSandiController extends Controller
{
    public function __invoke(): View
    {
        $penjaga = User::query()->where('role', Role::Penjaga)->where('status_aktif', true)->whereNotNull('no_hp')->first();

        return view('auth.lupa-sandi-penyewa', [
            'noWaPenjaga' => $penjaga?->no_hp ?? config('renatha.no_wa'),
        ]);
    }
}
