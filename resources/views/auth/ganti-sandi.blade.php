@php $penyewa = auth()->user()->isPenyewa(); @endphp
<x-layouts.penyewa judul="Ganti kata sandi" :navigasi="! $wajib && $penyewa" aktif="profil" :kembali="$wajib ? null : (auth()->user()->halamanAwal())">
    @if ($wajib)
        <x-slot:header></x-slot:header>
    @endif
    <form method="POST" action="{{ route('sandi.simpan') }}" class="flex flex-col gap-4 px-2 pt-4"
          x-data="{ sandi: '', get skor() { let s = 0; if (this.sandi.length >= 8) s++; if (/[a-zA-Z]/.test(this.sandi) && /\d/.test(this.sandi)) s++; if (this.sandi.length >= 12) s++; if (/[^a-zA-Z0-9]/.test(this.sandi)) s++; return s; } }">
        @csrf
        @method('PUT')
        <div class="w-[52px] h-[52px] rounded-[14px] bg-warning-soft flex items-center justify-center">
            <x-icon name="lock" size="26" stroke="#7A4B00" />
        </div>
        <div>
            <h1 class="m-0 mb-1.5 text-2xl font-bold">Buat kata sandi baru</h1>
            <p class="m-0 text-sm leading-relaxed text-muted">
                {{ $wajib ? 'Ini login pertama Anda. Ganti sandi awal dari pengelola sebelum melanjutkan.' : 'Masukkan sandi lama, lalu buat sandi baru.' }}
            </p>
        </div>
        <div class="field">
            <label for="sandi_lama" class="label">{{ $wajib ? 'Sandi awal dari pengelola' : 'Sandi lama' }}</label>
            <input id="sandi_lama" name="sandi_lama" type="password" required autocomplete="current-password" class="input">
            <x-error for="sandi_lama" />
        </div>
        <div class="field">
            <label for="password" class="label">Sandi baru</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="input" x-model="sandi">
            <x-error for="password" />
        </div>
        <div class="grid grid-cols-4 gap-1" aria-hidden="true">
            <template x-for="i in 4"><span class="h-[5px] rounded-[3px]" :class="i <= skor ? 'bg-terracotta' : 'bg-line-soft'"></span></template>
        </div>
        <div class="text-xs text-terracotta font-bold -mt-2" x-text="(skor >= 3 ? 'Kuat' : (skor === 2 ? 'Cukup' : 'Lemah')) + ' · minimal 8 karakter, huruf dan angka'">Minimal 8 karakter, huruf dan angka</div>
        <div class="field">
            <label for="password_confirmation" class="label">Ulangi sandi baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input">
        </div>
        <button type="submit" class="btn btn-gelap btn-blok !h-[50px] !text-[15px]">Simpan dan lanjutkan</button>
    </form>
    @if ($wajib)
        <form method="POST" action="{{ route('logout') }}" class="px-2">
            @csrf
            <button type="submit" class="text-sm font-bold text-terracotta bg-transparent border-0 p-0 cursor-pointer">Keluar</button>
        </form>
    @endif
</x-layouts.penyewa>
