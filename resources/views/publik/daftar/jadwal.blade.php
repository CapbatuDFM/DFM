<x-layouts.publik judul="Jadwal survei">
    <x-langkah-daftar :aktif="2" />
    <form method="POST" action="{{ route('daftar.jadwal.simpan') }}" class="kartu !p-7 !gap-[18px]"
          x-data="{ tanggal: @js(old('tanggal', '')), jam: @js(old('jam', '')), terisi: @js($terisi),
                    penuh(j) { return (this.terisi[this.tanggal] || []).includes(j) } }">
        @csrf
        <div>
            <h1 class="m-0 mb-1.5 text-[26px] font-bold">Jadwal survei</h1>
            <p class="m-0 text-sm text-muted">Slot yang abu-abu sudah dipesan orang lain.</p>
        </div>
        <div class="flex flex-col gap-2">
            <div class="label">Tanggal</div>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(80px,1fr))] gap-2">
                @foreach ($tanggal as $t)
                    <button type="button" x-on:click="tanggal = '{{ $t->toDateString() }}'; if (penuh(jam)) jam = ''"
                            :class="tanggal === '{{ $t->toDateString() }}' ? 'border-terracotta bg-terracotta text-white' : 'border-line-strong bg-white text-ink'"
                            class="flex flex-col items-center justify-center gap-0.5 h-16 rounded-xl cursor-pointer border">
                        <span class="text-xs">{{ $t->translatedFormat('D') }}</span>
                        <span class="text-lg font-extrabold">{{ $t->day }}</span>
                    </button>
                @endforeach
            </div>
            <input type="hidden" name="tanggal" :value="tanggal">
            <x-error for="tanggal" />
        </div>
        <div class="flex flex-col gap-2">
            <div class="label">Jam</div>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(120px,1fr))] gap-2">
                @foreach ($jam as $j)
                    <button type="button" x-on:click="if (! penuh('{{ $j }}')) jam = '{{ $j }}'" :disabled="penuh('{{ $j }}')"
                            :class="penuh('{{ $j }}') ? 'border-line-strong bg-surface-3 text-[#9EA2A6] cursor-not-allowed' : (jam === '{{ $j }}' ? 'border-terracotta bg-terracotta text-white cursor-pointer' : 'border-line-strong bg-white text-ink cursor-pointer')"
                            class="h-12 rounded-full text-sm font-bold border">
                        {{ $j }}<span x-show="penuh('{{ $j }}')"> (penuh)</span>
                    </button>
                @endforeach
            </div>
            <input type="hidden" name="jam" :value="jam">
            <x-error for="jam" />
            @if (placeholder(config('renatha.jam_survei')[0] ?? null))
                <p class="m-0 bantuan">Jam survei: [JAM SURVEI]</p>
            @endif
        </div>
        <div class="field">
            <label for="catatan" class="label">Catatan (opsional)</label>
            <textarea id="catatan" name="catatan" rows="2" maxlength="255" class="input" placeholder="mis. saya datang bersama orang tua">{{ old('catatan') }}</textarea>
        </div>
        <div class="flex gap-2.5">
            <a href="{{ route('daftar') }}" class="btn btn-garis btn-besar">Kembali</a>
            <button type="submit" class="btn btn-gelap btn-besar flex-1" :disabled="! tanggal || ! jam">Kirim pendaftaran</button>
        </div>
    </form>
</x-layouts.publik>
