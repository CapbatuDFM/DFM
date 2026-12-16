{{-- $baru: true untuk tipe baru. Saat ubah, nilai diisi Alpine dari "t". --}}
@php
    $form = $baru ? 'tipe-baru' : 'edit-tipe';
    $old = fn ($k, $d = '') => old('_form') === $form ? old($k, $d) : $d;
    $id = $baru ? 'baru' : 'ubah';
    $error = old('_form') === $form;
@endphp
<div class="grid grid-cols-2 gap-3">
    <div class="field">
        <label class="label" for="nama_tipe_{{ $id }}">Nama tipe</label>
        <input id="nama_tipe_{{ $id }}" name="nama_tipe" type="text" required maxlength="50" class="input" placeholder="mis. Size XL"
               value="{{ $old('nama_tipe') }}" @unless($baru) x-bind:value="t.nama_tipe ?? @js($old('nama_tipe'))" @endunless>
        @if ($error) <x-error for="nama_tipe" /> @endif
    </div>
    <div class="field">
        <label class="label" for="ukuran_{{ $id }}">Ukuran</label>
        <input id="ukuran_{{ $id }}" name="ukuran" type="text" required maxlength="30" class="input" placeholder="mis. 4×5 m"
               value="{{ $old('ukuran') }}" @unless($baru) x-bind:value="t.ukuran ?? @js($old('ukuran'))" @endunless>
        @if ($error) <x-error for="ukuran" /> @endif
    </div>
</div>
<div class="field">
    <label class="label" for="harga_{{ $id }}">Harga per bulan (Rp)</label>
    <input id="harga_{{ $id }}" name="harga_bulanan" type="number" min="100000" step="50000" required class="input" placeholder="2000000"
           value="{{ $old('harga_bulanan') }}" @unless($baru) x-bind:value="t.harga_bulanan ?? @js($old('harga_bulanan'))" @endunless>
    @if ($error) <x-error for="harga_bulanan" /> @endif
</div>
<div class="field">
    <label class="label" for="deskripsi_tipe_{{ $id }}">Deskripsi singkat</label>
    <input id="deskripsi_tipe_{{ $id }}" name="deskripsi" type="text" maxlength="255" class="input" placeholder="mis. Ruang lebih lega untuk kerja."
           value="{{ $old('deskripsi') }}" @unless($baru) x-bind:value="t.deskripsi ?? @js($old('deskripsi'))" @endunless>
    @if ($error) <x-error for="deskripsi" /> @endif
</div>
<div class="field">
    <label class="label" for="fasilitas_tipe_{{ $id }}">Fasilitas kamar (pisahkan dengan koma)</label>
    <textarea id="fasilitas_tipe_{{ $id }}" name="fasilitas" rows="3" maxlength="1000" class="input !h-auto py-2.5" placeholder="Kasur, Lemari, AC, Smart TV"
              @unless($baru) x-text="t.fasilitas ?? @js($old('fasilitas'))" @endunless>{{ $baru ? $old('fasilitas') : '' }}</textarea>
    @if ($error) <x-error for="fasilitas" /> @endif
</div>
<div class="field">
    <label class="label" for="foto_tipe_{{ $id }}">Foto kamar{{ $baru ? ' (opsional)' : ' baru (kosongkan jika tidak diganti)' }}</label>
    <input id="foto_tipe_{{ $id }}" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="input-file">
    <span class="bantuan">JPG, PNG, atau WebP, maksimal 4 MB.</span>
    @if ($error) <x-error for="foto" /> @endif
</div>
