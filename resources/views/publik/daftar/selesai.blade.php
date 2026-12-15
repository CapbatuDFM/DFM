<x-layouts.publik judul="Survei terjadwal">
    <x-langkah-daftar :aktif="3" />
    <section class="kartu !p-7 !gap-[18px] items-center text-center">
        <div class="w-[68px] h-[68px] rounded-full bg-success-soft flex items-center justify-center">
            <x-icon name="check" size="34" stroke="#24633A" />
        </div>
        <h1 class="m-0 text-[26px] font-bold">Survei terjadwal</h1>
        <p class="m-0 text-[15px] text-muted leading-relaxed">Penjaga kos sudah menerima jadwal Anda. Simpan kode di bawah untuk cek status dan mengunggah bukti DP setelah survei.</p>
        <div class="w-full bg-surface-2 rounded-[14px] p-4 flex flex-col gap-2.5 text-left">
            <div class="flex justify-between text-sm"><span class="text-muted">Kode pendaftaran</span><b class="font-mono text-base">{{ $calon->kode_daftar }}</b></div>
            <div class="flex justify-between text-sm"><span class="text-muted">Survei</span><b>{{ tanggal($calon->surveiTerakhir->tanggal, 'D j M') }}, {{ $calon->surveiTerakhir->jamTampil() }}</b></div>
            <div class="flex justify-between text-sm"><span class="text-muted">Tipe kamar</span><b>{{ $calon->tipeKamar ? 'Kamar '.$calon->tipeKamar->nama_tipe.' '.str_replace(' m', '', $calon->tipeKamar->ukuran) : 'Bebas' }}</b></div>
            @unless (placeholder(config('renatha.alamat')))
                <div class="flex justify-between gap-4 text-sm"><span class="text-muted">Alamat</span><b class="text-right">{{ config('renatha.alamat') }}</b></div>
            @endunless
        </div>
        <a href="{{ route('cek-status') }}" class="btn btn-gelap btn-besar w-full">Cek status pendaftaran</a>
        <a href="{{ route('beranda') }}" class="text-sm font-bold no-underline">Kembali ke beranda</a>
    </section>
</x-layouts.publik>
