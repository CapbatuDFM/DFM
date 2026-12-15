<x-layouts.penyewa judul="Profil" :kembali="route('penyewa.beranda')" aktif="profil">
    <div class="kartu !p-[18px] !flex-row items-center">
        <div class="w-14 h-14 rounded-2xl bg-terracotta-soft text-terracotta font-extrabold text-xl flex items-center justify-center shrink-0">{{ $user->inisial() }}</div>
        <div>
            <div class="text-lg font-extrabold">{{ $user->nama }}</div>
            <div class="text-[13px] text-muted">
                @if ($sewa) Penghuni kamar {{ $sewa->kamar->kode_kamar }} sejak {{ tanggal($sewa->tanggal_masuk, 'M Y') }} @else Penyewa @endif
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('penyewa.profil.update') }}" class="kartu !p-[18px]">
        @csrf
        @method('PUT')
        <div class="field">
            <label for="no_hp" class="label">No. HP</label>
            <input id="no_hp" name="no_hp" type="tel" required class="input" value="{{ old('no_hp', format_hp($user->no_hp)) }}" autocomplete="tel">
            <div class="bantuan">Dipakai untuk masuk ke portal</div>
            <x-error for="no_hp" />
        </div>
        <div class="field">
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" class="input" value="{{ old('email', $user->email) }}" autocomplete="email">
            <x-error for="email" />
        </div>
        <div class="field">
            <label for="kontak_darurat" class="label">Kontak darurat</label>
            <input id="kontak_darurat" name="kontak_darurat" type="text" maxlength="100" class="input" value="{{ old('kontak_darurat', $penghuni?->kontak_darurat) }}" placeholder="Mis. Ibu">
            <x-error for="kontak_darurat" />
        </div>
        <div class="field">
            <label for="no_darurat" class="label">No. HP kontak darurat</label>
            <input id="no_darurat" name="no_darurat" type="tel" class="input" value="{{ old('no_darurat', $penghuni?->no_darurat ? format_hp($penghuni->no_darurat) : '') }}">
            <x-error for="no_darurat" />
        </div>
        <button type="submit" class="btn btn-gelap btn-besar !h-[50px]">Simpan perubahan</button>
    </form>

    <div class="text-[13px] text-muted leading-normal px-1">Nama, kamar, dan masa kontrak hanya bisa diubah oleh pengelola kos.</div>
    <a href="{{ route('sandi.ganti') }}" class="btn btn-garis-primer gap-2"><x-icon name="lock" size="18" />Ganti kata sandi</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-garis-primer btn-blok !border-[#F5C9B3] !text-[#9A3412]">Keluar</button>
    </form>
</x-layouts.penyewa>
