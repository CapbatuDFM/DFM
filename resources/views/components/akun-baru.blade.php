@props(['user'])
{{-- Sandi sementara: tampil sekali setelah akun dibuat/di-reset. --}}
@if ($info = session('akunBaru'))
    @php
        $login = $info['login'] ?? format_hp($user->no_hp);
        $portal = $user->isPenyewa() ? route('penyewa.login') : route('login');
        $pesan = "Halo {$user->nama}, berikut akun Renatha Living Anda.\nLogin: {$login}\nSandi sementara: {$info['sandi']}\nMasuk di: {$portal}\nSaat pertama masuk, Anda akan diminta membuat sandi baru.";
    @endphp
    <section class="rounded-[20px] border border-[#EBCDBF] bg-[#FDF8F5] p-5 flex flex-col gap-3" x-data="{ salin: false }">
        <div class="flex items-center gap-2">
            <x-icon name="key" stroke="#9C4A33" />
            <h2 class="m-0 text-[17px] font-bold">{{ $info['judul'] }}</h2>
        </div>
        <div class="grid sm:grid-cols-2 gap-3">
            <div class="bg-white rounded-[14px] border border-line-strong px-4 py-3">
                <div class="text-xs text-muted">Username</div>
                <div class="text-lg font-extrabold">{{ $login }}</div>
            </div>
            <div class="bg-white rounded-[14px] border border-line-strong px-4 py-3">
                <div class="text-xs text-muted">Sandi sementara</div>
                <div class="text-lg font-extrabold tracking-wider font-mono">{{ $info['sandi'] }}</div>
            </div>
        </div>
        <p class="m-0 text-[13px] text-muted">Sandi ini hanya tampil sekali. Kirimkan ke pengguna akun ini; ia wajib menggantinya saat login pertama.</p>
        <div class="flex flex-wrap gap-2">
            @if ($user->no_hp)
                <a href="{{ wa_link($user->no_hp, $pesan) }}" target="_blank" rel="noopener" class="btn btn-gelap">
                    <x-icon name="chat" size="18" /> Kirim lewat WhatsApp
                </a>
            @endif
            <button type="button" class="btn btn-garis" x-on:click="navigator.clipboard.writeText(@js($pesan)); salin = true">
                <span x-text="salin ? 'Tersalin' : 'Salin pesan'">Salin pesan</span>
            </button>
        </div>
    </section>
@endif
