{{-- $awal: true untuk barang baru (ada stok awal). Nilai diisi Alpine dari "barang" saat ubah. --}}
@php $old = fn ($k, $d = '') => old('_form') === ($awal ? 'barang-baru' : 'edit-barang') ? old($k, $d) : $d; @endphp
<div class="field">
    <label class="label" for="nama_barang_{{ $awal ? 'baru' : 'ubah' }}">Nama barang</label>
    <input id="nama_barang_{{ $awal ? 'baru' : 'ubah' }}" name="nama_barang" type="text" required maxlength="100" class="input"
           value="{{ $old('nama_barang') }}" @unless($awal) x-bind:value="barang.nama_barang ?? @js($old('nama_barang'))" @endunless>
    @if (old('_form') === ($awal ? 'barang-baru' : 'edit-barang')) <x-error for="nama_barang" /> @endif
</div>
<div class="grid grid-cols-2 gap-3">
    <div class="field">
        <label class="label" for="kategori_{{ $awal ? 'baru' : 'ubah' }}">Kategori</label>
        <input id="kategori_{{ $awal ? 'baru' : 'ubah' }}" name="kategori" type="text" list="daftar-kategori" required maxlength="50" class="input"
               value="{{ $old('kategori') }}" placeholder="Dapur / Kebersihan" @unless($awal) x-bind:value="barang.kategori ?? @js($old('kategori'))" @endunless>
        @if (old('_form') === ($awal ? 'barang-baru' : 'edit-barang')) <x-error for="kategori" /> @endif
    </div>
    <div class="field">
        <label class="label" for="satuan_{{ $awal ? 'baru' : 'ubah' }}">Satuan</label>
        <input id="satuan_{{ $awal ? 'baru' : 'ubah' }}" name="satuan" type="text" required maxlength="30" class="input"
               value="{{ $old('satuan') }}" placeholder="botol / pak / buah" @unless($awal) x-bind:value="barang.satuan ?? @js($old('satuan'))" @endunless>
        @if (old('_form') === ($awal ? 'barang-baru' : 'edit-barang')) <x-error for="satuan" /> @endif
    </div>
</div>
<div class="grid grid-cols-2 gap-3">
    @if ($awal)
        <div class="field">
            <label class="label" for="stok_baru">Stok awal</label>
            <input id="stok_baru" name="stok" type="number" min="0" required class="input" value="{{ $old('stok', 0) }}">
            @if (old('_form') === 'barang-baru') <x-error for="stok" /> @endif
        </div>
    @endif
    <div class="field">
        <label class="label" for="stok_minimum_{{ $awal ? 'baru' : 'ubah' }}">Stok minimum</label>
        <input id="stok_minimum_{{ $awal ? 'baru' : 'ubah' }}" name="stok_minimum" type="number" min="0" required class="input"
               value="{{ $old('stok_minimum', 1) }}" @unless($awal) x-bind:value="barang.stok_minimum ?? @js($old('stok_minimum'))" @endunless>
        @if (old('_form') === ($awal ? 'barang-baru' : 'edit-barang')) <x-error for="stok_minimum" /> @endif
    </div>
</div>
