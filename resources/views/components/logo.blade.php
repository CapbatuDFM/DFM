@props(['varian' => 'mark'])
@php
    $file = ['mark' => 'logo-mark.png', 'full' => 'logo-full.png', 'putih' => 'logo-full-white.png', 'asli' => 'logo-original.png'][$varian];
@endphp
<img src="{{ asset('images/'.$file) }}" {{ $attributes->merge(['alt' => '']) }}>
