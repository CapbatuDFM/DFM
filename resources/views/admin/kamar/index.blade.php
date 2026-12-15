<x-layouts.admin judul="Status kamar">
    <div class="flex flex-col gap-4" x-data="{ k: {} }">
        <div class="flex flex-wrap gap-4 text-[13px] text-muted">
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-[3px] bg-terracotta"></span>Terisi</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-[3px] bg-white border-2 border-dashed border-terracotta"></span>Kosong</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-[3px] bg-lamp"></span>Ditawarkan</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-[3px] bg-[#9EA2A6]"></span>Perbaikan</span>
        </div>

        <div class="grid grid-cols-[repeat(auto-fill,minmax(190px,1fr))] gap-3.5">
            @foreach ($kamar as $item)
                @php
                    $status = $item->status;
                    $penghuni = $item->sewaAktif?->penghuni;
                    $tawaran = $tawaran[$item->id] ?? null;
                    $kelas = match ($status) {
                        \App\Enums\StatusKamar::Terisi => 'bg-terracotta text-white',
                        \App\Enums\StatusKamar::Kosong => 'bg-white text-ink border-2 border-dashed border-terracotta',
                        \App\Enums\StatusKamar::Ditawarkan => 'bg-lamp text-ink',
                        \App\Enums\StatusKamar::Perbaikan => 'bg-[#E8E9EA] text-ink',
                    };
                    $badge = match ($status) {
                        \App\Enums\StatusKamar::Terisi => 'bg-success-soft text-success',
                        \App\Enums\StatusKamar::Kosong => 'bg-terracotta-tint text-terracotta',
                        \App\Enums\StatusKamar::Ditawarkan => 'bg-white text-[#9A3412]',
                        \App\Enums\StatusKamar::Perbaikan => 'bg-[#9EA2A6] text-white',
                    };
                    $keterangan = match ($status) {
                        \App\Enums\StatusKamar::Terisi => $penghuni?->user->nama,
                        \App\Enums\StatusKamar::Kosong => 'Siap ditawarkan ke antrian',
                        \App\Enums\StatusKamar::Ditawarkan => 'Ditawarkan ke '.($tawaran?->calonPenghuni->nama ?? 'antrean #1'),
                        \App\Enums\StatusKamar::Perbaikan => 'Sedang diperbaiki'.($item->catatan ? ' ('.$item->catatan.')' : ''),
                    };
                    $json = [
                        'kode' => $item->kode_kamar, 'status' => $status->value, 'label' => $status->label(), 'catatan' => $item->catatan,
                        'tipe' => 'Kamar '.$item->tipeKamar->nama_tipe.' · '.rupiah($item->tipeKamar->harga_bulanan).'/bulan · '.$item->tipeKamar->ukuran,
                        'lantai' => $item->lantai, 'keterangan' => $keterangan,
                        'penghuni_url' => $penghuni ? route('admin.penghuni.show', $penghuni) : null,
                        'kontrak' => $item->sewaAktif ? tanggal_pendek($item->sewaAktif->tanggal_masuk).' – '.tanggal_pendek($item->sewaAktif->tanggal_berakhir) : null,
                        'url' => route('admin.kamar.update', $item),
                        'fasilitas' => $item->tipeKamar->daftarFasilitas(),
                    ];
                @endphp
                <button type="button" x-on:click="k = @js($json); $dispatch('buka-modal', 'kamar')"
                        class="{{ $kelas }} rounded-2xl p-4 flex flex-col gap-1.5 min-h-[130px] text-left cursor-pointer hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-center w-full">
                        <span class="text-[22px] font-extrabold">{{ $item->kode_kamar }}</span>
                        <span class="badge {{ $badge }}">{{ $status->label() }}</span>
                    </div>
                    <div class="text-[13px] opacity-85">Kamar {{ $item->tipeKamar->nama_tipe }} · {{ rupiah_singkat($item->tipeKamar->harga_bulanan) }} · {{ $item->tipeKamar->ukuran }}</div>
                    <div class="text-sm font-semibold">{{ $keterangan }}</div>
                    <div class="text-xs opacity-80">Lantai {{ $item->lantai }} · KM dalam + water heater, full furnished, AC, Smart TV</div>
                </button>
            @endforeach
        </div>

        <x-modal name="kamar" judul="Detail kamar" :show="$errors->has('catatan')">
            <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <span class="text-[28px] font-extrabold font-display" x-text="k.kode"></span>
                    <span class="badge badge-neutral" x-text="k.label"></span>
                </div>
                <div class="text-sm text-muted" x-text="k.tipe + ' · Lantai ' + k.lantai"></div>
                <div class="text-sm font-semibold" x-text="k.keterangan"></div>
                <template x-if="k.kontrak"><div class="text-sm text-muted">Kontrak: <span x-text="k.kontrak"></span></div></template>
                <template x-if="k.penghuni_url"><a :href="k.penghuni_url" class="text-sm font-bold no-underline">Lihat data penghuni →</a></template>
                <div>
                    <div class="label mb-1.5">Fasilitas kamar</div>
                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="f in k.fasilitas"><span class="badge badge-neutral !font-semibold" x-text="f"></span></template>
                    </div>
                </div>
            </div>

            <template x-if="k.status === 'kosong' || k.status === 'perbaikan'">
                <form method="POST" :action="k.url" class="flex flex-col gap-3 border-t border-line-soft pt-4" x-data="{ s: k.status }">
                    @csrf
                    @method('PUT')
                    <div class="label">Ubah status</div>
                    <div class="segmen self-start">
                        <button type="button" :class="s === 'kosong' && 'aktif'" x-on:click="s = 'kosong'">Kosong</button>
                        <button type="button" :class="s === 'perbaikan' && 'aktif'" x-on:click="s = 'perbaikan'">Perbaikan</button>
                    </div>
                    <input type="hidden" name="status" :value="s">
                    <div class="field" x-show="s === 'perbaikan'">
                        <label for="catatan" class="label">Apa yang diperbaiki?</label>
                        <input id="catatan" name="catatan" type="text" maxlength="255" class="input" :value="k.catatan" placeholder="mis. plafon bocor">
                        <x-error for="catatan" />
                    </div>
                    <button type="submit" class="btn btn-gelap">Simpan status</button>
                </form>
            </template>
            <template x-if="k.status === 'terisi'">
                <p class="m-0 bantuan border-t border-line-soft pt-4">Kamar terisi menjadi kosong lewat aksi <b>Penghuni keluar</b> di menu Penghuni.</p>
            </template>
            <template x-if="k.status === 'ditawarkan'">
                <p class="m-0 bantuan border-t border-line-soft pt-4">Kamar sedang ditawarkan. Lanjutkan di menu <a href="{{ route('admin.daftar-tunggu.index') }}">Daftar Tunggu</a>.</p>
            </template>
        </x-modal>
    </div>
</x-layouts.admin>
