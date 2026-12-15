@php
    $besok = today()->addDay();
    $tanggalAwal = old('tanggal', $slotHariIni ? today()->toDateString() : $besok->toDateString());
@endphp
<x-layouts.penyewa judul="Bersihkan kamar" :kembali="route('penyewa.beranda')" aktif="beranda">
    <div class="bg-terracotta-tint border border-[#EBCDBF] rounded-[20px] px-[18px] py-4 text-[13px] leading-normal">
        Area bersama dibersihkan rutin oleh penjaga. Untuk kamar, ajukan permintaan di sini. Layanan bersih kamar hanya pukul 08.00 sampai 13.00.
    </div>

    <form method="POST" action="{{ route('penyewa.kebersihan.store') }}" class="flex flex-col gap-3.5"
          x-data="{
              layanan: @js(old('layanan', ['Sapu dan pel', 'Buang sampah'])),
              tanggal: @js($tanggalAwal),
              hariIni: @js(today()->toDateString()),
              besok: @js($besok->toDateString()),
              slotHariIni: @js($slotHariIni),
              slot: @js(old('slot', $slotHariIni[0] ?? $slot[0])),
              bolehMasuk: @js((bool) old('boleh_masuk', true)),
              pilihTanggal: false,
              toggle(item) { this.layanan.includes(item) ? this.layanan = this.layanan.filter(i => i !== item) : this.layanan.push(item) },
              slotTersedia(s) { return this.tanggal !== this.hariIni || this.slotHariIni.includes(s) },
          }"
          x-init="$watch('tanggal', () => { if (! slotTersedia(slot)) slot = @js($slot).find(s => slotTersedia(s)) ?? slot })">
        @csrf
        <div class="kartu !p-[18px]">
            <div class="text-[13px] font-semibold">Yang perlu dibersihkan</div>
            <div class="flex flex-wrap gap-2">
                @foreach ($layanan as $item)
                    <button type="button" x-on:click="toggle(@js($item))"
                            class="h-[38px] px-3.5 rounded-full text-[13px] font-bold inline-flex items-center border cursor-pointer"
                            :class="layanan.includes(@js($item)) ? 'border-terracotta bg-terracotta text-white' : 'border-line-strong bg-white text-slate'">{{ $item }}</button>
                @endforeach
            </div>
            <template x-for="item in layanan" :key="item"><input type="hidden" name="layanan[]" :value="item"></template>
            <x-error for="layanan" />

            <div class="text-[13px] font-semibold">Kapan (pukul 08.00 sampai 13.00)</div>
            <div class="flex flex-wrap gap-2">
                <button type="button" x-on:click="tanggal = hariIni; pilihTanggal = false" @disabled(! $slotHariIni)
                        class="h-[38px] px-3.5 rounded-full text-[13px] font-bold inline-flex items-center border cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
                        :class="tanggal === hariIni && ! pilihTanggal ? 'border-terracotta bg-terracotta text-white' : 'border-line-strong bg-white text-slate'">Hari ini</button>
                <button type="button" x-on:click="tanggal = besok; pilihTanggal = false"
                        class="h-[38px] px-3.5 rounded-full text-[13px] font-bold inline-flex items-center border cursor-pointer"
                        :class="tanggal === besok && ! pilihTanggal ? 'border-terracotta bg-terracotta text-white' : 'border-line-strong bg-white text-slate'">Besok, {{ tanggal($besok, 'l j M') }}</button>
                <button type="button" x-on:click="pilihTanggal = true"
                        class="h-[38px] px-3.5 rounded-full text-[13px] font-bold inline-flex items-center border cursor-pointer"
                        :class="pilihTanggal ? 'border-terracotta bg-terracotta text-white' : 'border-line-strong bg-white text-slate'">Pilih tanggal</button>
            </div>
            <input type="date" class="input" x-show="pilihTanggal" x-cloak x-model="tanggal" min="{{ today()->toDateString() }}" max="{{ today()->addDays(14)->toDateString() }}" aria-label="Tanggal bersih kamar">
            <input type="hidden" name="tanggal" :value="tanggal">
            <x-error for="tanggal" />

            <div class="grid grid-cols-2 gap-1.5 bg-surface-3 p-1 rounded-full">
                @foreach ($slot as $s)
                    <button type="button" x-on:click="slot = @js($s)" :disabled="! slotTersedia(@js($s))"
                            class="h-10 rounded-full border-0 text-[13px] cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
                            :class="slot === @js($s) ? 'bg-white font-bold shadow-[0_1px_3px_rgba(0,0,0,.1)]' : 'bg-transparent font-semibold text-muted'">{{ str_replace('–', ' sampai ', $s) }}</button>
                @endforeach
            </div>
            <input type="hidden" name="slot" :value="slot">
            <x-error for="slot" />

            <label class="flex justify-between items-center gap-3 cursor-pointer">
                <div>
                    <div class="text-sm font-bold">Boleh masuk saat saya tidak di kamar</div>
                    <div class="text-xs text-muted">Penjaga memakai kunci cadangan</div>
                </div>
                <input type="hidden" name="boleh_masuk" :value="bolehMasuk ? 1 : 0">
                <button type="button" role="switch" :aria-checked="bolehMasuk" x-on:click="bolehMasuk = ! bolehMasuk"
                        class="w-12 h-7 rounded-full relative shrink-0 border-0 cursor-pointer transition-colors" :class="bolehMasuk ? 'bg-terracotta' : 'bg-[#CCCFD2]'">
                    <span class="absolute top-[3px] w-[22px] h-[22px] rounded-full bg-white transition-all" :class="bolehMasuk ? 'right-[3px]' : 'left-[3px]'"></span>
                </button>
            </label>

            <div class="field">
                <label for="catatan" class="label">Catatan untuk penjaga (opsional)</label>
                <textarea id="catatan" name="catatan" rows="2" maxlength="255" class="input !h-auto py-2.5 resize-none" placeholder="Mis. sampah ada di bawah meja.">{{ old('catatan') }}</textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-gelap btn-besar !h-[50px]">Kirim permintaan</button>
    </form>

    <div class="kartu !p-[18px] !gap-0">
        <h2 class="m-0 mb-1.5 text-base font-bold">Permintaan saya</h2>
        @forelse ($permintaan as $p)
            <div class="flex justify-between items-center gap-2.5 py-2.5 border-b border-surface-3 last:border-0">
                <div>
                    <div class="text-sm font-bold">{{ $p->tanggal->isToday() ? 'Hari ini' : tanggal($p->tanggal, 'l j M') }}, {{ $p->slotTampil() }}</div>
                    <div class="text-xs text-muted">{{ $p->layanan ?: 'Bersih kamar' }}</div>
                </div>
                @if ($p->status === \App\Enums\StatusKebersihan::Diminta)
                    <x-badge tone="neutral">Menunggu jadwal</x-badge>
                @else
                    <x-badge :status="$p->status" />
                @endif
            </div>
        @empty
            <div class="text-sm text-muted py-2">Belum ada permintaan.</div>
        @endforelse
    </div>
</x-layouts.penyewa>
