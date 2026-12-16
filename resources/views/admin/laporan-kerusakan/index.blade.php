<x-layouts.admin judul="Laporan kerusakan">
    <div class="flex flex-col gap-4" x-data="{ aksi: {} }">
        <div class="segmen self-start">
            <a href="{{ route('admin.laporan-kerusakan.index') }}" @class(['aktif' => $tab === 'aktif'])>Perlu ditangani</a>
            <a href="{{ route('admin.laporan-kerusakan.index', ['tab' => 'selesai']) }}" @class(['aktif' => $tab === 'selesai'])>Selesai</a>
        </div>

        @if ($laporan->isEmpty())
            <section class="kartu"><x-kosong>{{ $tab === 'aktif' ? 'Tidak ada laporan yang perlu ditangani.' : 'Belum ada laporan selesai.' }}</x-kosong></section>
        @else
            <div class="grid grid-cols-[repeat(auto-fill,minmax(280px,1fr))] gap-3.5">
                @foreach ($laporan as $l)
                    <article class="kartu !p-[18px] !gap-2.5">
                        <div class="flex justify-between items-center gap-2">
                            <span class="text-[13px] text-muted">{{ $l->penghuni->user->nama }} · {{ $l->kamar->kode_kamar }}</span>
                            <x-badge :status="$l->status" />
                        </div>
                        <div class="text-base font-bold">{{ $l->judul() }}</div>
                        <div class="text-xs text-muted -mt-1">
                            {{ $l->kode() }} · {{ $l->kategori }}@if ($l->barang) · {{ $l->barang }}@endif
                            @if ($l->mendesak()) · <span class="font-bold text-danger">Mendesak</span>@endif
                        </div>
                        <div class="text-sm text-slate leading-normal">{{ $l->deskripsi }}</div>
                        @if ($l->foto)
                            <a href="{{ route('admin.laporan-kerusakan.foto', $l) }}" target="_blank">
                                <img src="{{ route('admin.laporan-kerusakan.foto', $l) }}" alt="Foto dari penyewa" class="w-full aspect-[16/7] object-cover rounded-[10px] bg-surface-3">
                            </a>
                        @endif
                        @if ($l->catatan_penanganan)
                            <div class="text-[13px] bg-white rounded-xl px-3 py-2"><span class="text-muted">Catatan:</span> {{ $l->catatan_penanganan }}</div>
                        @endif
                        <div class="flex justify-between items-center mt-auto">
                            <span class="text-xs text-muted">{{ tanggal($l->tanggal_lapor, 'j M Y') }}@if ($l->tanggal_selesai) · selesai {{ tanggal($l->tanggal_selesai, 'j M') }}@endif</span>
                            @if ($l->status === \App\Enums\StatusLaporan::Baru)
                                <button type="button" class="btn btn-kecil btn-gelap"
                                        x-on:click="aksi = @js(['judul' => 'Proses laporan', 'url' => route('admin.laporan-kerusakan.proses', $l), 'nama' => $l->judul(), 'wajib' => true, 'tombol' => 'Proses']); $dispatch('buka-modal', 'tindak')">Proses</button>
                            @elseif ($l->status === \App\Enums\StatusLaporan::Diproses)
                                <button type="button" class="btn btn-kecil btn-gelap"
                                        x-on:click="aksi = @js(['judul' => 'Tandai selesai', 'url' => route('admin.laporan-kerusakan.selesai', $l), 'nama' => $l->judul(), 'wajib' => false, 'tombol' => 'Tandai selesai']); $dispatch('buka-modal', 'tindak')">Tandai selesai</button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $laporan->links() }}
        @endif

        <x-modal name="tindak" judul="Tindak lanjut laporan" :show="$errors->has('catatan_penanganan')">
            <form method="POST" :action="aksi.url || @js(aksi_lama())" class="flex flex-col gap-3.5">
                @csrf
                <input type="hidden" name="_aksi" :value="aksi.url || @js(aksi_lama())">
                <p class="m-0 text-sm"><b x-text="aksi.nama"></b></p>
                <div class="field">
                    <label for="catatan_penanganan" class="label">Pesan untuk penyewa <span x-show="! aksi.wajib" class="font-normal text-muted">(opsional)</span></label>
                    <textarea id="catatan_penanganan" name="catatan_penanganan" rows="3" maxlength="500" class="input !h-auto py-2.5" :required="aksi.wajib" placeholder="Mis. teknisi datang besok pukul 10.00.">{{ old('catatan_penanganan') }}</textarea>
                    <x-error for="catatan_penanganan" />
                </div>
                <button type="submit" class="btn btn-gelap btn-blok" x-text="aksi.tombol || 'Simpan'">Simpan</button>
            </form>
        </x-modal>
    </div>
</x-layouts.admin>
