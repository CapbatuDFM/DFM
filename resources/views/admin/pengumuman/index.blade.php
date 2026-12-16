<x-layouts.admin judul="Pengumuman">
    <div class="flex flex-wrap gap-4 items-start" x-data="{ target: @js(old('target', 'semua')) }">
        <section class="kartu flex-[1_1_380px]">
            <h2 class="kartu-judul">Kirim pengumuman ke penghuni</h2>
            <p class="m-0 text-sm text-muted">Pengumuman muncul di beranda dan notifikasi portal penyewa, mis. "Air lantai 2 sudah diisi".</p>
            <form method="POST" action="{{ route('admin.pengumuman.store') }}" class="flex flex-col gap-4">
                @csrf
                <div class="field">
                    <span class="label">Dikirim ke</span>
                    <div class="segmen self-start flex-wrap">
                        <button type="button" :class="target === 'semua' && 'aktif'" x-on:click="target = 'semua'">Semua ({{ $jumlahPenerima['semua'] }})</button>
                        @foreach ($lantai as $l)
                            <button type="button" :class="target === '{{ $l }}' && 'aktif'" x-on:click="target = '{{ $l }}'">Lantai {{ $l }} ({{ $jumlahPenerima[$l] }})</button>
                        @endforeach
                    </div>
                    <input type="hidden" name="target" :value="target">
                    <span class="bantuan">Angka dalam kurung = jumlah penghuni aktif yang menerima.</span>
                    <x-error for="target" />
                </div>
                <div class="field">
                    <label for="judul" class="label">Judul</label>
                    <input id="judul" name="judul" type="text" maxlength="100" required class="input" value="{{ old('judul') }}" placeholder="mis. Air lantai 2 sudah diisi">
                    <x-error for="judul" />
                </div>
                <div class="field">
                    <label for="pesan" class="label">Isi pengumuman</label>
                    <textarea id="pesan" name="pesan" rows="4" maxlength="500" required class="input !h-auto py-2.5" placeholder="mis. Tandon air lantai 2 sudah terisi penuh, air bisa dipakai kembali.">{{ old('pesan') }}</textarea>
                    <x-error for="pesan" />
                </div>
                <button type="submit" class="btn btn-gelap btn-besar">Kirim pengumuman</button>
            </form>
        </section>

        <section class="kartu !gap-2.5 flex-[1_1_380px]">
            <h2 class="kartu-judul">Riwayat pengumuman</h2>
            @forelse ($riwayat as $p)
                <div class="baris !items-start">
                    <div class="flex flex-col gap-0.5">
                        <b>{{ $p->judul }}</b>
                        <span class="text-[13px] text-muted">{{ $p->pesan }}</span>
                        <span class="text-xs text-muted">{{ $p->targetLabel() }} · {{ $p->jumlah_penerima }} penerima · oleh {{ $p->pengirim->nama }}</span>
                    </div>
                    <span class="text-[13px] text-muted whitespace-nowrap">{{ tanggal($p->created_at, 'j M, H.i') }}</span>
                </div>
            @empty
                <x-kosong>Belum ada pengumuman.</x-kosong>
            @endforelse
        </section>
    </div>
</x-layouts.admin>
