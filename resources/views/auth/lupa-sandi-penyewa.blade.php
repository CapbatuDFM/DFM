<x-layouts.penyewa judul="Lupa kata sandi" :kembali="route('penyewa.login')" :navigasi="false">
    <div class="kartu !p-[18px]">
        <h2 class="m-0 text-lg font-bold">Atur ulang lewat pengelola</h2>
        <p class="m-0 text-sm leading-relaxed text-slate">Akun penyewa dibuat oleh pengelola kos, jadi pengaturan ulang sandi juga dilakukan oleh penjaga atau manager.</p>
    </div>
    <div class="kartu !p-[18px]">
        @foreach ([['Hubungi penjaga kos', 'Lewat WhatsApp atau langsung di kos', true], ['Penjaga membuat sandi sementara', 'Dari menu Penghuni di panel pengelola', true], ['Masuk dengan sandi sementara', 'Lalu buat sandi baru sendiri', false]] as [$judul, $ket, $centang])
            <div class="flex gap-3 items-start">
                @if ($centang)
                    <span class="w-7 h-7 rounded-full bg-terracotta flex items-center justify-center shrink-0"><x-icon name="check" size="16" stroke="#FFFFFF" /></span>
                @else
                    <span class="w-7 h-7 rounded-full border-2 border-[#CCCFD2] shrink-0"></span>
                @endif
                <div>
                    <div @class(['text-sm font-bold', 'text-ink' => $centang, 'text-muted' => ! $centang])>{{ $judul }}</div>
                    <div class="text-xs text-muted">{{ $ket }}</div>
                </div>
            </div>
        @endforeach
    </div>
    <div x-data="{ hp: '' }" class="flex flex-col gap-3.5">
        <div class="field">
            <label for="hp" class="label">No. HP terdaftar</label>
            <input id="hp" type="tel" inputmode="tel" x-model="hp" class="input" placeholder="0812-xxxx-xxxx">
        </div>
        @if ($noWaPenjaga)
            <a :href="'{{ wa_link($noWaPenjaga) }}?text=' + encodeURIComponent('Halo, saya penyewa Renatha Living dengan No. HP ' + hp + '. Saya lupa kata sandi portal penyewa, mohon dibuatkan sandi sementara.')"
               target="_blank" rel="noopener" class="btn btn-gelap btn-blok !h-[50px] !text-[15px]">Minta atur ulang ke penjaga</a>
        @else
            <div class="banner banner-kuning">Nomor WhatsApp penjaga belum diatur. Silakan temui penjaga langsung di kos.</div>
        @endif
        <a href="{{ route('penyewa.login') }}" class="btn btn-garis-primer btn-blok">Kembali ke halaman masuk</a>
    </div>
</x-layouts.penyewa>
