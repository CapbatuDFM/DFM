<x-layouts.admin judul="Daftar tunggu">
    <div class="flex flex-col gap-4">
        @foreach ($kamarKosong as $k)
            @php $keluar = $k->sewa->first()?->tanggal_keluar; @endphp
            <div class="bg-terracotta-tint border border-[#EBCDBF] rounded-[20px] px-[18px] py-4 text-sm">
                Kamar {{ $k->kode_kamar }} kosong{{ $keluar ? ' sejak '.tanggal($keluar, 'j M') : '' }}. Antrian #1 berhak ditawari lebih dulu.
            </div>
        @endforeach

        <section class="kartu">
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead><tr><th>Urutan</th><th>Nama calon</th><th>Tanggal DP</th><th>DP</th><th>Kamar diminta</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($antrean as $i => $a)
                            @php
                                $c = $a->calonPenghuni;
                                $dpDiterima = $c->pembayaranDp->firstWhere('status_verifikasi', \App\Enums\StatusVerifikasiDp::Diterima);
                                $kamarTawar = $tawaran[$a->id] ?? null;
                            @endphp
                            <tr @class(['bg-[#FDF8F5]' => $a->status === \App\Enums\StatusAntrean::Ditawarkan])>
                                <td class="!font-extrabold !text-lg text-terracotta">#{{ $i + 1 }}</td>
                                <td class="font-semibold">{{ $c->nama }}<div class="text-xs text-muted font-normal"><a href="{{ wa_link($c->no_hp) }}" target="_blank" rel="noopener" class="!text-muted no-underline">{{ format_hp($c->no_hp) }}</a></div></td>
                                <td class="whitespace-nowrap">{{ tanggal_pendek($a->tanggal_dp) }}</td>
                                <td class="whitespace-nowrap">{{ $dpDiterima ? rupiah($dpDiterima->jumlah) : '-' }}</td>
                                <td>{{ $c->tipeKamar ? 'Kamar '.$c->tipeKamar->nama_tipe : 'Bebas' }}</td>
                                <td>
                                    @if ($a->status === \App\Enums\StatusAntrean::Ditawarkan)
                                        <x-badge tone="warning">Ditawari {{ $a->kamarDitawarkan?->kode_kamar }}</x-badge>
                                    @else
                                        <x-badge tone="neutral">Menunggu</x-badge>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex flex-wrap gap-1.5 items-center">
                                        @if ($a->status === \App\Enums\StatusAntrean::Ditawarkan)
                                            <a href="{{ route('admin.penghuni.index', ['calon' => $c->id]) }}" class="btn btn-gelap !h-[38px] !px-3.5 !text-[13px]">Jadikan penghuni</a>
                                            <form method="POST" action="{{ route('admin.daftar-tunggu.batal-tawaran', $a) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-kecil btn-garis">Batalkan tawaran</button>
                                            </form>
                                        @elseif ($kamarTawar)
                                            <form method="POST" action="{{ route('admin.daftar-tunggu.tawarkan', [$a, $kamarTawar]) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-gelap !h-[38px] !px-3.5 !text-[13px]">Tawarkan {{ $kamarTawar->kode_kamar }}</button>
                                            </form>
                                        @else
                                            <span class="text-[13px] text-muted">Menunggu giliran</span>
                                        @endif
                                        <form method="POST" action="{{ route('admin.daftar-tunggu.keluarkan', $a) }}" x-data x-on:submit="if (! confirm('Keluarkan {{ e($c->nama) }} dari daftar tunggu?')) $event.preventDefault()">
                                            @csrf
                                            <button type="submit" class="bg-transparent border-0 p-1 cursor-pointer text-muted hover:text-danger" title="Keluarkan dari antrean" aria-label="Keluarkan dari antrean"><x-icon name="x" size="16" /></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-kosong>Daftar tunggu kosong.</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="mt-1 mb-0 text-[13px] text-muted">Urutan otomatis berdasarkan tanggal pembayaran DP. Penghuni baru otomatis mendapat akun portal penyewa.</p>
        </section>
    </div>
</x-layouts.admin>
