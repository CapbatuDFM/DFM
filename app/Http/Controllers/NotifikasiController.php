<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * UC18 Lihat Notifikasi (penyewa) dan notifikasi pengelola. Dibuka = ditandai dibaca.
 */
class NotifikasiController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $notifikasi = $user->notifikasi()->latest()->limit(50)->get();

        $user->notifikasi()->belumDibaca()->update(['sudah_dibaca' => true]);

        return view($user->isPenyewa() ? 'penyewa.notifikasi' : 'admin.notifikasi', ['notifikasi' => $notifikasi]);
    }
}
