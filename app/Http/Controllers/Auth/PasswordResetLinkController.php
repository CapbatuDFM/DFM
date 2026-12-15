<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

/**
 * Lupa sandi pemilik: tautan reset dikirim ke email.
 * Penjaga minta reset ke pemilik; penyewa minta reset ke penjaga.
 */
class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        Password::sendResetLink([
            'email' => strtolower($request->string('email')),
            'role' => Role::Pemilik->value,
        ]);

        // Pesan sama untuk semua email supaya tidak membocorkan akun mana yang terdaftar.
        return back()->with('status', 'Jika email tersebut terdaftar sebagai pemilik, tautan atur ulang sandi sudah dikirim.');
    }
}
