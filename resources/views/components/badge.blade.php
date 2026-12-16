@props(['status' => null, 'tone' => null])
{{-- Badge status: kirim enum (punya label() & tone()) atau tone + slot. --}}
<span {{ $attributes->class(['badge', 'badge-'.($tone ?? $status?->tone() ?? 'neutral')]) }}>{{ $slot->isEmpty() ? $status?->label() : $slot }}</span>
