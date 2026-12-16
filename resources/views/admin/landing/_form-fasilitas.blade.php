{{-- $baru: true untuk tambah (foto wajib). Saat ubah, nilai diisi Alpine dari "f". --}}
@php
    $form = $baru ? 'fasilitas-baru' : 'edit-fasilitas';
    $old = fn ($k) => old('_form') === $form ? old($k) : '';
    $id = $baru ? 'baru' : 'ubah';
@endphp
<div class="field">
    <label class="label" for="nama_{{ $id }}">Nama fasilitas</label>
    <input id="nama_{{ $id }}" name="nama" type="text" required maxlength="100" class="input" placeholder="mis. Dapur bersama"
           value="{{ $old('nama') }}" @unless($baru) x-bind:value="f.nama ?? @js($old('nama'))" @endunless>
    @if (old('_form') === $form) <x-error for="nama" /> @endif
</div>
<div class="field">
    <label class="label" for="deskripsi_{{ $id }}">Keterangan (opsional)</label>
    <input id="deskripsi_{{ $id }}" name="deskripsi" type="text" maxlength="255" class="input" placeholder="mis. Dapur lengkap untuk semua penghuni."
           value="{{ $old('deskripsi') }}" @unless($baru) x-bind:value="f.deskripsi ?? @js($old('deskripsi'))" @endunless>
    @if (old('_form') === $form) <x-error for="deskripsi" /> @endif
</div>
<div class="field">
    <label class="label" for="foto_{{ $id }}">Foto{{ $baru ? '' : ' baru (kosongkan jika tidak diganti)' }}</label>
    <input id="foto_{{ $id }}" name="foto" type="file" accept="image/jpeg,image/png,image/webp" @if($baru) required @endif class="input-file">
    <span class="bantuan">JPG, PNG, atau WebP, maksimal 4 MB.</span>
    @if (old('_form') === $form) <x-error for="foto" /> @endif
</div>
