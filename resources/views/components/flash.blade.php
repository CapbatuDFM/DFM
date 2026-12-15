{{-- Pesan sukses/gagal setelah aksi (session 'sukses' / 'gagal'). --}}
@if (session('sukses'))
    <div {{ $attributes->class('banner banner-hijau') }} role="status">
        <x-icon name="check" stroke="#24633A" />
        <span>{!! session('sukses') !!}</span>
    </div>
@endif
@if (session('gagal'))
    <div {{ $attributes->class('banner banner-merah') }} role="alert">
        <x-icon name="alert" stroke="#B42318" />
        <span>{{ session('gagal') }}</span>
    </div>
@endif
