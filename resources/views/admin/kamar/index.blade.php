<x-layouts.admin judul="Status kamar">
    @php $aksiLama = aksi_lama(); @endphp
    <div class="flex flex-col gap-4" x-data="{ k: {}, t: {}, aksiTipe: '', bukaTipe(item) { this.t = item; this.aksiTipe = item.url; $dispatch('buka-modal', 'edit-tipe') } }">
        @can('manager')
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" class="btn btn-garis !text-ink" x-on:click="$dispatch('buka-modal', 'tipe-baru')">+ Tipe kamar</button>
                <button type="button" class="btn btn-gelap" x-on:click="$dispatch('buka-modal', 'kamar-baru')">+ Tambah kamar</button>
            </div>
        @endcan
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
                        'url_hapus' => route('admin.kamar.destroy', $item),
                        'url_data' => route('admin.kamar.data', $item), 'tipe_kamar_id' => $item->tipe_kamar_id,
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

            @can('manager')
                <button type="button" class="btn btn-garis !text-ink self-start" x-on:click="$dispatch('tutup-modal'); $nextTick(() => $dispatch('buka-modal', 'edit-kamar'))">Ubah data kamar</button>
            @endcan

            <template x-if="k.status === 'kosong' || k.status === 'perbaikan'">
                <div class="flex flex-col gap-4">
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
                @can('manager')
                    <form method="POST" :action="k.url_hapus" x-on:submit="if (! confirm('Hapus kamar ' + k.kode + '? Kamar yang pernah disewa tidak bisa dihapus.')) $event.preventDefault()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[13px] font-bold text-danger bg-transparent border-0 p-0 cursor-pointer">Hapus kamar ini</button>
                    </form>
                @endcan
                </div>
            </template>
            <template x-if="k.status === 'terisi'">
                <p class="m-0 bantuan border-t border-line-soft pt-4">Kamar terisi menjadi kosong lewat aksi <b>Penghuni keluar</b> di menu Penghuni.</p>
            </template>
            <template x-if="k.status === 'ditawarkan'">
                <p class="m-0 bantuan border-t border-line-soft pt-4">Kamar sedang ditawarkan. Lanjutkan di menu <a href="{{ route('admin.daftar-tunggu.index') }}">Daftar Tunggu</a>.</p>
            </template>
        </x-modal>

        @can('manager')
            <section class="kartu">
                <div>
                    <h2 class="kartu-judul">Tipe kamar</h2>
                    <p class="m-0 text-sm text-muted">Nama, harga, deskripsi, dan foto tipe kamar tampil di landing page.</p>
                </div>
                <div class="grid grid-cols-[repeat(auto-fill,minmax(240px,1fr))] gap-4">
                    @foreach ($tipeKamar as $tipe)
                        @php
                            $jsonTipe = [
                                'nama_tipe' => $tipe->nama_tipe, 'ukuran' => $tipe->ukuran, 'harga_bulanan' => (int) $tipe->harga_bulanan,
                                'deskripsi' => $tipe->deskripsi, 'fasilitas' => $tipe->fasilitas, 'url' => route('admin.tipe-kamar.update', $tipe),
                            ];
                        @endphp
                        <div class="bg-white rounded-2xl p-3 flex flex-col gap-2.5">
                            @if ($tipe->fotoUrl())
                                <img src="{{ $tipe->fotoUrl() }}" alt="Kamar {{ $tipe->nama_tipe }}" class="w-full aspect-[4/3] object-cover rounded-xl">
                            @else
                                <div class="w-full aspect-[4/3] rounded-xl bg-[#E8E9EA] flex items-center justify-center text-[13px] text-muted">Belum ada foto</div>
                            @endif
                            <div>
                                <div class="text-sm font-bold">Kamar {{ $tipe->nama_tipe }} · {{ rupiah($tipe->harga_bulanan) }}/bulan</div>
                                <div class="text-[13px] text-muted">{{ $tipe->ukuran }} · {{ $tipe->kamar_count }} kamar</div>
                            </div>
                            <div class="flex gap-2 mt-auto">
                                <button type="button" class="btn btn-kecil btn-garis !text-ink" x-on:click="bukaTipe(@js($jsonTipe))">Ubah</button>
                                @if ($tipe->kamar_count === 0)
                                    <form method="POST" action="{{ route('admin.tipe-kamar.destroy', $tipe) }}" onsubmit="return confirm('Hapus tipe {{ e($tipe->nama_tipe) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-kecil btn-bahaya">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <x-modal name="kamar-baru" judul="Tambah kamar" :show="$errors->any() && old('_form') === 'kamar-baru'">
                <form method="POST" action="{{ route('admin.kamar.store') }}" class="flex flex-col gap-4">
                    @csrf
                    <input type="hidden" name="_form" value="kamar-baru">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="field">
                            <label for="kode_kamar" class="label">Nomor kamar</label>
                            <input id="kode_kamar" name="kode_kamar" type="text" maxlength="10" required class="input" value="{{ old('kode_kamar') }}" placeholder="mis. 107">
                            <x-error for="kode_kamar" />
                        </div>
                        <div class="field">
                            <label for="lantai" class="label">Lantai</label>
                            <input id="lantai" name="lantai" type="number" min="1" max="50" required class="input" value="{{ old('lantai', 1) }}">
                            <x-error for="lantai" />
                        </div>
                    </div>
                    <div class="field">
                        <label for="tipe_kamar_id" class="label">Tipe kamar</label>
                        <select id="tipe_kamar_id" name="tipe_kamar_id" required class="input">
                            @foreach ($tipeKamar as $tipe)
                                <option value="{{ $tipe->id }}" @selected(old('tipe_kamar_id') == $tipe->id)>Kamar {{ $tipe->nama_tipe }} · {{ rupiah($tipe->harga_bulanan) }}/bulan</option>
                            @endforeach
                        </select>
                        <x-error for="tipe_kamar_id" />
                    </div>
                    <p class="m-0 bantuan">Kamar baru berstatus Kosong dan langsung tampil tersedia di landing page.</p>
                    <button type="submit" class="btn btn-gelap btn-besar">Tambah kamar</button>
                </form>
            </x-modal>

            <x-modal name="edit-kamar" judul="Ubah data kamar" :show="$errors->any() && old('_form') === 'edit-kamar'">
                <form method="POST" :action="k.url_data || @js($aksiLama)" class="flex flex-col gap-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form" value="edit-kamar">
                    <input type="hidden" name="_aksi" :value="k.url_data || @js($aksiLama)">
                    @php $oldEdit = fn ($key) => old('_form') === 'edit-kamar' ? old($key) : null; @endphp
                    <div class="grid grid-cols-2 gap-3">
                        <div class="field">
                            <label for="kode_kamar_ubah" class="label">Nomor kamar</label>
                            <input id="kode_kamar_ubah" name="kode_kamar" type="text" maxlength="10" required class="input" value="{{ $oldEdit('kode_kamar') }}" x-bind:value="k.kode ?? @js($oldEdit('kode_kamar'))">
                            @if (old('_form') === 'edit-kamar') <x-error for="kode_kamar" /> @endif
                        </div>
                        <div class="field">
                            <label for="lantai_ubah" class="label">Lantai</label>
                            <input id="lantai_ubah" name="lantai" type="number" min="1" max="50" required class="input" value="{{ $oldEdit('lantai') }}" x-bind:value="k.lantai ?? @js($oldEdit('lantai'))">
                            @if (old('_form') === 'edit-kamar') <x-error for="lantai" /> @endif
                        </div>
                    </div>
                    <div class="field">
                        <label for="tipe_kamar_ubah" class="label">Tipe kamar</label>
                        <select id="tipe_kamar_ubah" name="tipe_kamar_id" required class="input" x-effect="if (k.tipe_kamar_id) $el.value = k.tipe_kamar_id">
                            @foreach ($tipeKamar as $tipe)
                                <option value="{{ $tipe->id }}" @selected($oldEdit('tipe_kamar_id') == $tipe->id)>Kamar {{ $tipe->nama_tipe }} · {{ rupiah($tipe->harga_bulanan) }}/bulan</option>
                            @endforeach
                        </select>
                        @if (old('_form') === 'edit-kamar') <x-error for="tipe_kamar_id" /> @endif
                    </div>
                    <p class="m-0 bantuan">Status kamar diubah lewat detail kamar. Jika kamar sedang terisi, tagihan penghuninya tetap memakai harga kontrak.</p>
                    <button type="submit" class="btn btn-gelap btn-besar">Simpan perubahan</button>
                </form>
            </x-modal>

            <x-modal name="tipe-baru" judul="Tipe kamar baru" :show="$errors->any() && old('_form') === 'tipe-baru'">
                <form method="POST" action="{{ route('admin.tipe-kamar.store') }}" enctype="multipart/form-data" class="flex flex-col gap-4">
                    @csrf
                    <input type="hidden" name="_form" value="tipe-baru">
                    @include('admin.kamar._form-tipe', ['baru' => true])
                    <button type="submit" class="btn btn-gelap btn-besar">Tambah tipe</button>
                </form>
            </x-modal>

            <x-modal name="edit-tipe" judul="Ubah tipe kamar" :show="$errors->any() && old('_form') === 'edit-tipe'">
                <form method="POST" :action="aksiTipe || @js($aksiLama)" enctype="multipart/form-data" class="flex flex-col gap-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form" value="edit-tipe">
                    <input type="hidden" name="_aksi" :value="aksiTipe || @js($aksiLama)">
                    @include('admin.kamar._form-tipe', ['baru' => false])
                    <button type="submit" class="btn btn-gelap btn-besar">Simpan perubahan</button>
                </form>
            </x-modal>
        @endcan
    </div>
</x-layouts.admin>
