<x-layouts.penyewa judul="Lapor kerusakan" :kembali="route('penyewa.beranda')" aktif="lapor">
    <form method="POST" action="{{ route('penyewa.lapor.store') }}" enctype="multipart/form-data" class="flex flex-col gap-3.5"
          x-data="{ kategori: @js(old('kategori', 'Listrik')), urgensi: @js(old('urgensi', 'biasa')), pratinjau: null }">
        @csrf
        <div class="kartu !p-[18px]">
            <div class="text-[13px] font-semibold">Kategori</div>
            <div class="flex flex-wrap gap-2">
                @foreach ($kategori as $k)
                    <button type="button" x-on:click="kategori = @js($k)"
                            class="h-[38px] px-3.5 rounded-full text-[13px] font-bold inline-flex items-center border cursor-pointer"
                            :class="kategori === @js($k) ? 'border-terracotta bg-terracotta text-white' : 'border-line-strong bg-white text-slate'">{{ $k }}</button>
                @endforeach
            </div>
            <input type="hidden" name="kategori" :value="kategori">
            <x-error for="kategori" />

            <div class="field">
                <label for="barang" class="label">Barang yang rusak</label>
                <select id="barang" name="barang" class="input">
                    <option value="">Bukan barang kamar / lainnya</option>
                    @foreach ($barangKamar as $b)
                        <option value="{{ $b }}" @selected(old('barang', $barangDipilih) === $b)>{{ $b }}</option>
                    @endforeach
                </select>
                <x-error for="barang" />
            </div>

            <div class="field">
                <label for="deskripsi" class="label">Ceritakan masalahnya</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" required maxlength="1000" class="input !h-auto py-2.5 resize-none" placeholder="Mis. lampu tidak menyala sejak semalam, sudah coba ganti saklar.">{{ old('deskripsi') }}</textarea>
                <x-error for="deskripsi" />
            </div>

            <label class="w-full aspect-[16/7] bg-surface-3 rounded-xl flex items-center justify-center text-[13px] text-muted cursor-pointer overflow-hidden">
                <template x-if="pratinjau"><img :src="pratinjau" alt="Pratinjau foto" class="w-full h-full object-cover"></template>
                <span x-show="! pratinjau" class="flex items-center gap-2"><x-icon name="camera" size="18" stroke="#5E6266" />Tambah foto (opsional)</span>
                <input type="file" name="foto" accept="image/*" class="sr-only" x-on:change="const f = $event.target.files[0]; pratinjau = f ? URL.createObjectURL(f) : null">
            </label>
            <x-error for="foto" />

            <div class="text-[13px] font-semibold">Tingkat urgensi</div>
            <div class="grid grid-cols-2 gap-1.5 bg-surface-3 p-1 rounded-full">
                @foreach (['biasa' => 'Biasa', 'mendesak' => 'Mendesak'] as $nilai => $label)
                    <button type="button" x-on:click="urgensi = @js($nilai)" class="h-[38px] rounded-full border-0 text-[13px] cursor-pointer"
                            :class="urgensi === @js($nilai) ? 'bg-white font-bold shadow-[0_1px_3px_rgba(0,0,0,.1)]' : 'bg-transparent font-semibold text-muted'">{{ $label }}</button>
                @endforeach
            </div>
            <input type="hidden" name="urgensi" :value="urgensi">
        </div>
        <button type="submit" class="btn btn-gelap btn-besar !h-[50px]">Kirim laporan</button>
    </form>

    <div class="kartu !p-[18px] !gap-0">
        <h2 class="m-0 mb-1.5 text-base font-bold">Laporan saya</h2>
        @forelse ($laporan as $l)
            <a href="{{ route('penyewa.laporan.show', $l) }}" class="flex justify-between items-center gap-2 py-2.5 border-b border-surface-3 last:border-0 no-underline !text-ink">
                <div>
                    <div class="text-sm font-bold">{{ $l->judul() }}</div>
                    <div class="text-xs text-muted">{{ tanggal($l->tanggal_lapor, 'j M Y') }}</div>
                </div>
                <x-badge :status="$l->status" />
            </a>
        @empty
            <div class="text-sm text-muted py-2">Belum ada laporan.</div>
        @endforelse
    </div>
</x-layouts.penyewa>
