<x-layouts.admin judul="Inventaris barang">
    @php
        // Kembalikan action form setelah validasi gagal, hanya jika URL internal panel admin.
        $aksiLama = str_starts_with((string) old('_aksi'), url('/admin')) ? old('_aksi') : '';
    @endphp
    <div class="flex flex-col gap-4"
         x-data="{ barang: {}, jenis: @js(old('jenis', 'keluar')), aksiTransaksi: '', aksiEdit: '',
                   bukaTransaksi(b, j) { this.barang = b; this.jenis = j; this.aksiTransaksi = b.url_transaksi; $dispatch('buka-modal', 'transaksi') },
                   bukaEdit(b) { this.barang = b; this.aksiEdit = b.url_edit; $dispatch('buka-modal', 'edit-barang') } }">

        @if ($menipis->isNotEmpty())
            <div class="banner banner-oranye">
                <x-icon name="alert" stroke="#C2410C" class="shrink-0" />
                <span><b>{{ $menipis->count() }} barang</b> di bawah stok minimum: {{ $menipis->pluck('nama_barang')->join(', ') }}. Notifikasi juga dikirim ke email pemilik.</span>
            </div>
        @endif

        <section class="kartu">
            <div class="flex flex-wrap justify-between items-center gap-2">
                <h2 class="kartu-judul">Stok barang operasional</h2>
                <button type="button" class="btn btn-gelap" x-on:click="$dispatch('buka-modal', 'barang-baru')">+ Barang baru</button>
            </div>
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead><tr><th>Barang</th><th>Kategori</th><th>Stok</th><th>Minimum</th><th>Status</th><th>Catat</th></tr></thead>
                    <tbody>
                        @forelse ($barang as $item)
                            @php
                                $json = [
                                    'id' => $item->id, 'nama_barang' => $item->nama_barang, 'kategori' => $item->kategori,
                                    'satuan' => $item->satuan, 'stok' => $item->stok, 'stok_minimum' => $item->stok_minimum,
                                    'url_transaksi' => route('admin.inventaris.transaksi', $item), 'url_edit' => route('admin.inventaris.update', $item),
                                ];
                            @endphp
                            <tr>
                                <td class="font-semibold">
                                    <button type="button" class="bg-transparent border-0 p-0 font-semibold text-ink cursor-pointer hover:text-terracotta text-left" x-on:click="bukaEdit(@js($json))" title="Ubah data barang">{{ $item->nama_barang }}</button>
                                </td>
                                <td>{{ $item->kategori }}</td>
                                <td class="!font-extrabold !text-base">{{ $item->stok }} <span class="font-medium text-[13px] text-muted">{{ $item->satuan }}</span></td>
                                <td>{{ $item->stok_minimum }} {{ $item->satuan }}</td>
                                <td>
                                    @if ($item->stokMenipis())
                                        <x-badge tone="danger">Menipis</x-badge>
                                    @else
                                        <x-badge tone="success">Aman</x-badge>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex gap-1.5">
                                        <button type="button" class="btn btn-kecil btn-garis !text-ink" x-on:click="bukaTransaksi(@js($json), 'keluar')" @disabled($item->stok === 0)>− Keluar</button>
                                        <button type="button" class="btn btn-kecil btn-sukses" x-on:click="bukaTransaksi(@js($json), 'masuk')">+ Masuk</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-kosong>Belum ada barang. Tambahkan dengan tombol "+ Barang baru".</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="kartu !gap-2.5">
            <div class="flex justify-between items-center gap-2">
                <h2 class="kartu-judul">Riwayat mutasi terakhir</h2>
                <a href="{{ route('admin.inventaris.riwayat') }}" class="text-[13px] font-bold no-underline">Lihat semua</a>
            </div>
            @forelse ($mutasi as $m)
                <div class="baris">
                    <span>{{ $m->jenis->label() }} {{ $m->jumlah }} {{ $m->barang->satuan }} {{ $m->barang->nama_barang }}@if ($m->keterangan) ({{ $m->keterangan }})@endif</span>
                    <span class="text-muted whitespace-nowrap">{{ $m->tanggal->isToday() ? 'Hari ini' : ($m->tanggal->isYesterday() ? 'Kemarin' : tanggal($m->tanggal, 'j M')) }}, {{ $m->created_at->format('H.i') }}</span>
                </div>
            @empty
                <x-kosong>Belum ada mutasi stok.</x-kosong>
            @endforelse
        </section>

        {{-- Modal catat barang masuk/keluar --}}
        <x-modal name="transaksi" judul="Catat barang" :show="$errors->any() && old('_form') === 'transaksi'">
            <form method="POST" :action="aksiTransaksi || @js($aksiLama)" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="_form" value="transaksi">
                <input type="hidden" name="_aksi" :value="aksiTransaksi || @js($aksiLama)">
                <div class="segmen self-start">
                    <button type="button" :class="jenis === 'keluar' && 'aktif'" x-on:click="jenis = 'keluar'">− Barang keluar</button>
                    <button type="button" :class="jenis === 'masuk' && 'aktif'" x-on:click="jenis = 'masuk'">+ Barang masuk</button>
                </div>
                <input type="hidden" name="jenis" :value="jenis">
                <p class="m-0 text-sm text-muted" x-show="barang.nama_barang">
                    <b class="text-ink" x-text="barang.nama_barang"></b> · stok sekarang <span x-text="barang.stok"></span> <span x-text="barang.satuan"></span>
                </p>
                <div class="field">
                    <label for="jumlah" class="label">Jumlah</label>
                    <input id="jumlah" name="jumlah" type="number" min="1" :max="jenis === 'keluar' ? barang.stok : null" value="{{ old('jumlah', 1) }}" required class="input">
                    <x-error for="jumlah" />
                </div>
                <div class="field">
                    <label for="tanggal" class="label">Tanggal</label>
                    <input id="tanggal" name="tanggal" type="date" max="{{ today()->toDateString() }}" value="{{ old('tanggal', today()->toDateString()) }}" required class="input">
                    <x-error for="tanggal" />
                </div>
                <div class="field">
                    <label for="keterangan" class="label">Keterangan (opsional)</label>
                    <input id="keterangan" name="keterangan" type="text" value="{{ old('keterangan') }}" maxlength="255" class="input" :placeholder="jenis === 'keluar' ? 'mis. dapur bersama' : 'mis. beli di toko'">
                </div>
                <button type="submit" class="btn btn-gelap btn-besar">Simpan</button>
            </form>
        </x-modal>

        {{-- Modal barang baru --}}
        <x-modal name="barang-baru" judul="Barang baru" :show="$errors->any() && old('_form') === 'barang-baru'">
            <form method="POST" action="{{ route('admin.inventaris.store') }}" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="_form" value="barang-baru">
                @include('admin.inventaris._form-barang', ['awal' => true])
                <button type="submit" class="btn btn-gelap btn-besar">Tambah barang</button>
            </form>
        </x-modal>

        {{-- Modal ubah barang --}}
        <x-modal name="edit-barang" judul="Ubah data barang" :show="$errors->any() && old('_form') === 'edit-barang'">
            <form method="POST" :action="aksiEdit || @js($aksiLama)" class="flex flex-col gap-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form" value="edit-barang">
                <input type="hidden" name="_aksi" :value="aksiEdit || @js($aksiLama)">
                @include('admin.inventaris._form-barang', ['awal' => false])
                <p class="m-0 bantuan">Stok diubah lewat catatan barang masuk/keluar supaya riwayatnya tercatat.</p>
                <button type="submit" class="btn btn-gelap btn-besar">Simpan perubahan</button>
            </form>
        </x-modal>

        <datalist id="daftar-kategori">
            @foreach ($kategori as $k)<option value="{{ $k }}">@endforeach
        </datalist>
    </div>
</x-layouts.admin>
