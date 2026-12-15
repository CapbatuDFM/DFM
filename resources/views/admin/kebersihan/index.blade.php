@php use App\Enums\StatusKebersihan; @endphp
<x-layouts.admin judul="Kebersihan">
    <div class="flex flex-col gap-4" x-data="{ selesai: {} }">
        <div class="bg-terracotta-tint border border-[#EBCDBF] rounded-[20px] px-[18px] py-4 text-sm">
            Permintaan bersih kamar dari portal penyewa, dilayani pukul 08.00 sampai 13.00. Saat ditandai selesai, barang kebersihan yang terpakai (mis. kantong sampah) dicatat keluar di Inventaris.
        </div>
        <section class="kartu">
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead><tr><th>Penghuni</th><th>Kamar</th><th>Yang dibersihkan</th><th>Waktu diminta</th><th>Izin masuk</th><th>Catatan</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($permintaan as $p)
                            <tr>
                                <td class="font-semibold">{{ $p->penghuni->user->nama }}</td>
                                <td>{{ $p->penghuni->sewaAktif?->kamar->kode_kamar ?? '-' }}</td>
                                <td>{{ $p->layanan ?: '-' }}</td>
                                <td class="whitespace-nowrap">{{ $p->tanggal->isToday() ? 'Hari ini' : tanggal($p->tanggal, 'l j M') }}, {{ $p->slotTampil() }}</td>
                                <td>{{ $p->boleh_masuk ? 'Boleh' : 'Tunggu penghuni' }}</td>
                                <td class="text-[13px] text-muted">
                                    {{ $p->catatan ?: '-' }}
                                    @if ($p->transaksiBarang->isNotEmpty())
                                        <div class="text-xs">Terpakai: {{ $p->transaksiBarang->map(fn ($t) => $t->jumlah.' '.$t->barang->satuan.' '.strtolower($t->barang->nama_barang))->join(', ') }}</div>
                                    @endif
                                </td>
                                <td><x-badge :status="$p->status" /></td>
                                <td>
                                    @if ($p->status === StatusKebersihan::Diminta)
                                        <form method="POST" action="{{ route('admin.kebersihan.jadwalkan', $p) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-kecil btn-gelap whitespace-nowrap">Jadwalkan</button>
                                        </form>
                                    @elseif ($p->status === StatusKebersihan::Dijadwalkan)
                                        <button type="button" class="btn btn-kecil btn-gelap whitespace-nowrap"
                                                x-on:click="selesai = @js(['nama' => $p->penghuni->user->nama, 'url' => route('admin.kebersihan.selesai', $p)]); $dispatch('buka-modal', 'selesai')">Tandai selesai</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8"><x-kosong>Belum ada permintaan bersih kamar.</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <x-modal name="selesai" judul="Tandai bersih kamar selesai" :show="$errors->has('barang') || $errors->has('jumlah')">
            <form method="POST" :action="selesai.url || @js(aksi_lama())" class="flex flex-col gap-3.5">
                @csrf
                <input type="hidden" name="_aksi" :value="selesai.url || @js(aksi_lama())">
                <p class="m-0 text-sm">Kamar <b x-text="selesai.nama"></b>. Isi barang yang terpakai, kosongkan jika tidak ada.</p>
                @foreach ($barangKebersihan as $b)
                    <div class="flex items-center justify-between gap-3">
                        <label for="barang-{{ $b->id }}" class="text-sm">{{ $b->nama_barang }} <span class="text-xs text-muted">(stok {{ $b->stok }} {{ $b->satuan }})</span></label>
                        <input id="barang-{{ $b->id }}" name="barang[{{ $b->id }}]" type="number" min="0" max="{{ $b->stok }}" class="input !w-24 !h-10"
                               value="{{ old('barang.'.$b->id, str_contains(strtolower($b->nama_barang), 'kantong sampah') && $b->stok > 0 ? 1 : 0) }}">
                    </div>
                @endforeach
                <x-error for="barang" />
                <x-error for="jumlah" />
                <button type="submit" class="btn btn-gelap btn-blok">Selesai</button>
            </form>
        </x-modal>
    </div>
</x-layouts.admin>
