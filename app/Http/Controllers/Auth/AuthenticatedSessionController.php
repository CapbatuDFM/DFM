<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /** Login manager & penjaga (desktop). */
    public function create(): View
    {
        return view('auth.login');
    }

    /** Login portal penyewa (mobile). */
    public function createPenyewa(): View
    {
        return view('auth.login-penyewa');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        if ($user->wajib_ganti_sandi) {
            return redirect()->route('sandi.ganti');
        }

        return redirect()->intended($user->halamanAwal());
    }

    public function destroy(Request $request): RedirectResponse
    {
        $penyewa = $request->user()?->isPenyewa();

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($penyewa ? 'penyewa.login' : 'login');
    }
}
