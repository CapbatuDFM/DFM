<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * UC02 Ganti Kata Sandi: wajib saat login pertama (sandi awal dari pengelola).
 */
class GantiSandiController extends Controller
{
    public function edit(Request $request): View
    {
        return view('auth.ganti-sandi', ['wajib' => $request->user()->wajib_ganti_sandi]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sandi_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:sandi_lama', Password::min(8)->letters()->numbers()],
        ], [
            'sandi_lama.current_password' => 'Sandi awal/lama tidak cocok.',
            'password.different' => 'Sandi baru harus berbeda dari sandi lama.',
        ], [
            'sandi_lama' => 'sandi lama',
            'password' => 'sandi baru',
        ]);

        $request->user()->forceFill([
            'password' => $data['password'],
            'wajib_ganti_sandi' => false,
        ])->save();

        return redirect($request->user()->halamanAwal())->with('sukses', 'Kata sandi baru tersimpan.');
    }
}
