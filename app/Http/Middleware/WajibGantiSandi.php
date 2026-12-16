<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Login pertama (masih memakai sandi awal) wajib mengganti sandi sebelum membuka menu lain.
 */
class WajibGantiSandi
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->wajib_ganti_sandi && ! $request->routeIs('sandi.ganti', 'sandi.simpan', 'logout')) {
            return redirect()->route('sandi.ganti');
        }

        return $next($request);
    }
}
