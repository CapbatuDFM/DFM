<x-layouts.admin judul="Akun & kata sandi">
    @if (session('akunBaru'))
        @php $penjagaBaru = \App\Models\User::where('email', session('akunBaru')['login'] ?? null)->first(); @endphp
        @if ($penjagaBaru) <x-akun-baru :user="$penjagaBaru" /> @endif
    @endif

    <div class="flex flex-wrap gap-5 items-start">
        <form method="POST" action="{{ route('admin.akun.update') }}" class="kartu flex-[1_1_380px] !gap-4">
            @csrf
            @method('PUT')
            <h2 class="kartu-judul">Profil saya</h2>
            <div class="field"><label class="label" for="nama">Nama</label><input id="nama" name="nama" class="input" required value="{{ old('nama', $user->nama) }}">@if (old('_form') !== 'penjaga')<x-error for="nama" />@endif</div>
            <div class="field"><label class="label" for="email">Email (untuk masuk{{ $user->isManager() ? ' & reset sandi' : '' }})</label><input id="email" name="email" type="email" class="input" required value="{{ old('email', $user->email) }}">@if (old('_form') !== 'penjaga')<x-error for="email" />@endif</div>
            <div class="field"><label class="label" for="no_hp">No. HP</label><input id="no_hp" name="no_hp" type="tel" class="input" value="{{ old('no_hp', $user->no_hp ? format_hp($user->no_hp) : '') }}">@if (old('_form') !== 'penjaga')<x-error for="no_hp" />@endif</div>
            <div class="flex flex-wrap gap-2">
                <button type="submit" class="btn btn-gelap">Simpan profil</button>
                <a href="{{ route('sandi.ganti') }}" class="btn btn-garis"><x-icon name="lock" size="18" /> Ganti kata sandi</a>
            </div>
        </form>

        @can('manager')
            <section class="kartu flex-[2_1_480px]" x-data>
                <div class="flex flex-wrap justify-between items-center gap-2">
                    <h2 class="kartu-judul">Akun penjaga</h2>
                    <button type="button" class="btn btn-gelap" x-on:click="$dispatch('buka-modal', 'penjaga-baru')">+ Akun penjaga</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="tabel">
                        <thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($penjaga as $p)
                                <tr>
                                    <td class="font-semibold">{{ $p->nama }}</td>
                                    <td>{{ $p->email }}</td>
                                    <td>{{ format_hp($p->no_hp) }}</td>
                                    <td>
                                        @if (! $p->status_aktif) <x-badge tone="neutral">Nonaktif</x-badge>
                                        @elseif ($p->wajib_ganti_sandi) <x-badge tone="warning">Belum ganti sandi</x-badge>
                                        @else <x-badge tone="success">Aktif</x-badge> @endif
                                    </td>
                                    <td>
                                        <div class="flex gap-1.5">
                                            <form method="POST" action="{{ route('admin.akun.penjaga.reset-sandi', $p) }}" x-on:submit="if (! confirm('Reset sandi {{ e($p->nama) }}?')) $event.preventDefault()">
                                                @csrf
                                                <button type="submit" class="btn btn-kecil btn-garis">Reset sandi</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.akun.penjaga.aktif', $p) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-kecil btn-garis">{{ $p->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5"><x-kosong>Belum ada akun penjaga.</x-kosong></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <x-modal name="penjaga-baru" judul="Akun penjaga baru" :show="$errors->any() && old('_form') === 'penjaga'">
                <form method="POST" action="{{ route('admin.akun.penjaga.store') }}" class="flex flex-col gap-4">
                    @csrf
                    <input type="hidden" name="_form" value="penjaga">
                    <div class="field"><label class="label" for="pj_nama">Nama</label><input id="pj_nama" name="nama" class="input" required value="{{ old('_form') === 'penjaga' ? old('nama') : '' }}">@if (old('_form') === 'penjaga')<x-error for="nama" />@endif</div>
                    <div class="field"><label class="label" for="pj_email">Email (untuk masuk)</label><input id="pj_email" name="email" type="email" class="input" required value="{{ old('_form') === 'penjaga' ? old('email') : '' }}">@if (old('_form') === 'penjaga')<x-error for="email" />@endif</div>
                    <div class="field"><label class="label" for="pj_hp">No. HP</label><input id="pj_hp" name="no_hp" type="tel" class="input" required value="{{ old('_form') === 'penjaga' ? old('no_hp') : '' }}">@if (old('_form') === 'penjaga')<x-error for="no_hp" />@endif</div>
                    <p class="m-0 bantuan">Sandi sementara dibuat otomatis dan wajib diganti saat login pertama.</p>
                    <button type="submit" class="btn btn-gelap btn-besar">Buat akun</button>
                </form>
            </x-modal>
        @endcan
    </div>
</x-layouts.admin>
