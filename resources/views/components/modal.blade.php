@props(['name', 'judul', 'show' => false])
{{-- Modal Alpine. Buka dengan: $dispatch('buka-modal', 'nama') --}}
<div x-data="{ buka: @js($show) }"
     x-on:buka-modal.window="if ($event.detail === '{{ $name }}') buka = true"
     x-on:tutup-modal.window="buka = false"
     x-on:keydown.escape.window="buka = false"
     x-show="buka" x-cloak class="modal-latar" x-transition.opacity>
    <div class="modal-kotak" role="dialog" aria-modal="true" aria-labelledby="modal-{{ $name }}" x-on:click.outside="buka = false" {{ $attributes }}>
        <div class="flex items-start justify-between gap-3">
            <h2 id="modal-{{ $name }}" class="m-0 text-xl font-bold">{{ $judul }}</h2>
            <button type="button" class="w-9 h-9 rounded-full bg-surface-2 flex items-center justify-center shrink-0" x-on:click="buka = false" aria-label="Tutup">
                <x-icon name="x" size="18" />
            </button>
        </div>
        {{ $slot }}
    </div>
</div>
