<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PenghuniService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Profil pengelola + kelola akun penjaga (pemilik), termasuk UC44 Reset Sandi Penjaga.
 */
class AkunController extends Controller
{
    public function show(Request $request): View
    {
        return view('admin.akun', [
            'user' => $request->user(),
            'penjaga' => Gate::allows('pemilik') ? User::query()->where('role', Role::Penjaga)->orderBy('nama')->get() : collect(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $request->merge(['no_hp' => User::normalisasiNoHp($request->input('no_hp'))]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'regex:/^08\d{8,12}$/', Rule::unique('users', 'no_hp')->ignore($user->id)],
        ], ['no_hp.regex' => 'No. HP harus nomor Indonesia yang valid.']);

        $user->update($data);

        return back()->with('sukses', 'Profil diperbarui.');
    }

    public function storePenjaga(Request $request, PenghuniService $service): RedirectResponse
    {
        Gate::authorize('pemilik');
        $request->merge(['no_hp' => User::normalisasiNoHp($request->input('no_hp'))]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'regex:/^08\d{8,12}$/', 'unique:users,no_hp'],
        ], ['no_hp.regex' => 'No. HP harus nomor Indonesia yang valid.']);

        $sandi = $service->sandiSementara();
        User::create([...$data, 'password' => $sandi, 'role' => Role::Penjaga, 'wajib_ganti_sandi' => true]);

        return back()->with('akunBaru', ['sandi' => $sandi, 'judul' => 'Akun penjaga dibuat', 'login' => $data['email']]);
    }

    public function resetSandiPenjaga(User $penjaga, PenghuniService $service): RedirectResponse
    {
        Gate::authorize('pemilik');
        abort_unless($penjaga->isPenjaga(), 404);

        $sandi = $service->resetSandi($penjaga);

        return back()->with('akunBaru', ['sandi' => $sandi, 'judul' => 'Sandi sementara untuk '.$penjaga->nama, 'login' => $penjaga->email]);
    }

    public function aktifPenjaga(User $penjaga): RedirectResponse
    {
        Gate::authorize('pemilik');
        abort_unless($penjaga->isPenjaga(), 404);

        $penjaga->update(['status_aktif' => ! $penjaga->status_aktif]);

        return back()->with('sukses', 'Akun '.e($penjaga->nama).($penjaga->status_aktif ? ' diaktifkan.' : ' dinonaktifkan.'));
    }
}
