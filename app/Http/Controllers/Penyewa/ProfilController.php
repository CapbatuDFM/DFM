<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyewa\ProfilRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * UC17 Kelola Profil: No. HP (username), email, kontak darurat.
 */
class ProfilController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();

        return view('penyewa.profil', [
            'user' => $user,
            'penghuni' => $user->penghuni,
            'sewa' => $user->penghuni?->sewaAktif()->with('kamar')->first(),
        ]);
    }

    public function update(ProfilRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $request->user()->update($request->safe()->only(['no_hp', 'email']));
            $request->user()->penghuni?->update($request->safe()->only(['kontak_darurat', 'no_darurat']));
        });

        return back()->with('sukses', 'Profil tersimpan. Gunakan No. HP baru saat masuk berikutnya.');
    }
}
