<x-layouts.penyewa judul="Unggah bukti" :kembali="route('penyewa.tagihan')" aktif="tagihan">
    <form method="POST" action="{{ route('penyewa.tagihan.unggah', $tagihan) }}" enctype="multipart/form-data" class="flex flex-col gap-3.5"
          x-data="{ pratinjau: null, nama: '', ukuran: '' }">
        @csrf
        <div class="kartu !p-[18px]">
            <h2 class="m-0 text-base font-bold">Foto bukti transfer</h2>
            <label class="w-full aspect-[4/3] bg-surface-3 rounded-xl flex items-center justify-center text-[13px] text-muted cursor-pointer overflow-hidden">
                <template x-if="pratinjau"><img :src="pratinjau" alt="Pratinjau bukti transfer" class="w-full h-full object-contain"></template>
                <span x-show="! pratinjau" class="flex flex-col items-center gap-2"><x-icon name="camera" size="28" stroke="#5E6266" />Ketuk untuk memilih foto</span>
                <input type="file" name="bukti_transfer" accept="image/*" required class="sr-only" x-ref="berkas"
                       x-on:change="const f = $event.target.files[0]; if (f) { pratinjau = URL.createObjectURL(f); nama = f.name; ukuran = Math.round(f.size / 1024) + ' KB'; }">
            </label>
            <div class="flex justify-between items-center text-[13px]" x-show="nama" x-cloak>
                <span class="font-bold truncate" x-text="nama + ' · ' + ukuran"></span>
                <button type="button" class="bg-transparent border-0 p-0 text-terracotta font-bold cursor-pointer" x-on:click="$refs.berkas.click()">Ganti foto</button>
            </div>
            <x-error for="bukti_transfer" />
        </div>
        <div class="kartu !p-[18px]">
            <div class="field">
                <label for="tanggal_bayar" class="label">Tanggal transfer</label>
                <input id="tanggal_bayar" name="tanggal_bayar" type="date" required class="input" max="{{ today()->toDateString() }}" value="{{ old('tanggal_bayar', today()->toDateString()) }}">
                <x-error for="tanggal_bayar" />
            </div>
            <div class="field">
                <label for="nama_akun" class="label">Nama penyewa</label>
                <input id="nama_akun" type="text" readonly class="input bg-white" value="{{ auth()->user()->nama }}">
            </div>
            <div class="field">
                <label for="jumlah" class="label">Nominal ditransfer (Rp)</label>
                <input id="jumlah" name="jumlah" type="text" inputmode="numeric" required class="input" value="{{ old('jumlah', (int) $tagihan->jumlah) }}">
                <x-error for="jumlah" />
            </div>
        </div>
        <button type="submit" class="btn btn-gelap btn-besar !h-[50px]">Kirim bukti pembayaran</button>
    </form>
</x-layouts.penyewa>
