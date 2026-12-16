@props(['for'])
@error($for)
    <div {{ $attributes->class('error') }}>{{ $message }}</div>
@enderror
