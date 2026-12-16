<x-layouts.admin judul="Landing page" subjudul="Atur foto dan galeri yang dilihat calon penghuni">
    @php $aksiLama = aksi_lama(); @endphp
    <div class="flex flex-col gap-4" x-data="{ f: {}, aksiEdit: '', bukaEdit(item) { this.f = item; this.aksiEdit = item.url; $dispatch('buka-modal', 'edit-fasilitas') } }">
        <div class="banner banner-kuning">
            <x-icon name="alert" stroke="#7A4B00" class="shrink-0" />
            <span>Perubahan langsung tampil di <a href="{{ route('beranda') }}" target="_blank" rel="noopener">landing page</a>. Foto & harga tipe kamar serta tambah kamar diatur di menu <a href="{{ route('admin.kamar.index') }}">Kamar</a>.</span>
        </div>

        <section class="kartu">
            <h2 class="kartu-judul">Foto utama</h2>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(280px,1fr))] gap-4">
                @foreach (\App\Support\FotoLanding::SLOT as $slot => $label)
                    <div class="bg-white rounded-2xl p-4 flex flex-col gap-3">
                        <div class="flex justify-between items-center gap-2">
                            <b class="text-sm">{{ $label }}</b>
                            @if (\App\Support\FotoLanding::sudahDiunggah($slot))
                                <x-badge tone="info">Foto unggahan</x-badge>
                            @else
                                <x-badge tone="neutral">Foto bawaan</x-badge>
                            @endif
                        </div>
                        <img src="{{ \App\Support\FotoLanding::url($slot) }}" alt="{{ $label }}" class="w-full aspect-[4/3] object-cover rounded-xl bg-[#E8E9EA]">
                        <form method="POST" action="{{ route('admin.landing.foto', $slot) }}" enctype="multipart/form-data" class="flex flex-col gap-2">
                            @csrf
                            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required class="input-file" aria-label="Pilih {{ strtolower($label) }}">
                            @if (old('_slot') === $slot) <x-error for="foto" /> @endif
                            <input type="hidden" name="_slot" value="{{ $slot }}">
                            <button type="submit" class="btn btn-gelap">Ganti foto</button>
                        </form>
                        @if (\App\Support\FotoLanding::sudahDiunggah($slot))
                            <form method="POST" action="{{ route('admin.landing.foto.hapus', $slot) }}" onsubmit="return confirm('Kembalikan ke foto bawaan?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[13px] font-bold text-danger bg-transparent border-0 p-0 cursor-pointer">Kembalikan ke foto bawaan</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
            <p class="m-0 bantuan">Format JPG, PNG, atau WebP, maksimal 4 MB.</p>
        </section>

        <section class="kartu">
            <div class="flex flex-wrap justify-between items-center gap-2">
                <h2 class="kartu-judul">Galeri fasilitas bersama</h2>
                <button type="button" class="btn btn-gelap" x-on:click="$dispatch('buka-modal', 'fasilitas-baru')">+ Tambah fasilitas</button>
            </div>
            <div class="grid grid-cols-[repeat(auto-fill,minmax(220px,1fr))] gap-4">
                @forelse ($fasilitas as $item)
                    @php $json = ['nama' => $item->nama, 'deskripsi' => $item->deskripsi, 'url' => route('admin.landing.fasilitas.update', $item)]; @endphp
                    <div class="bg-white rounded-2xl p-3 flex flex-col gap-2.5">
                        @if ($item->fotoUrl())
                            <img src="{{ $item->fotoUrl() }}" alt="{{ $item->nama }}" class="w-full aspect-[4/3] object-cover rounded-xl">
                        @else
                            <div class="w-full aspect-[4/3] rounded-xl bg-[#E8E9EA] flex items-center justify-center text-[13px] text-muted">Belum ada foto</div>
                        @endif
                        <div>
                            <div class="text-sm font-bold">{{ $item->nama }}</div>
                            <div class="text-[13px] text-muted">{{ $item->deskripsi ?: '-' }}</div>
                        </div>
                        <div class="flex gap-2 mt-auto">
                            <button type="button" class="btn btn-kecil btn-garis !text-ink" x-on:click="bukaEdit(@js($json))">Ubah</button>
                            <form method="POST" action="{{ route('admin.landing.fasilitas.destroy', $item) }}" onsubmit="return confirm('Hapus {{ e($item->nama) }} dari galeri?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-kecil btn-bahaya">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <x-kosong>Galeri masih kosong. Tambahkan dengan tombol "+ Tambah fasilitas".</x-kosong>
                @endforelse
            </div>
        </section>

        <x-modal name="fasilitas-baru" judul="Tambah fasilitas" :show="$errors->any() && old('_form') === 'fasilitas-baru'">
            <form method="POST" action="{{ route('admin.landing.fasilitas.store') }}" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="_form" value="fasilitas-baru">
                @include('admin.landing._form-fasilitas', ['baru' => true])
                <button type="submit" class="btn btn-gelap btn-besar">Tambah ke galeri</button>
            </form>
        </x-modal>

        <x-modal name="edit-fasilitas" judul="Ubah fasilitas" :show="$errors->any() && old('_form') === 'edit-fasilitas'">
            <form method="POST" :action="aksiEdit || @js($aksiLama)" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form" value="edit-fasilitas">
                <input type="hidden" name="_aksi" :value="aksiEdit || @js($aksiLama)">
                @include('admin.landing._form-fasilitas', ['baru' => false])
                <button type="submit" class="btn btn-gelap btn-besar">Simpan perubahan</button>
            </form>
        </x-modal>
    </div>
</x-layouts.admin>
