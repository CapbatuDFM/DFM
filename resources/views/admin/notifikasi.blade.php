<x-layouts.admin judul="Notifikasi">
    <section class="kartu !p-0 overflow-hidden !gap-0">
        @forelse ($notifikasi as $n)
            <a href="{{ $n->tautan ?: '#' }}" @class(['flex gap-3 items-start px-5 py-4 border-b border-surface-3 last:border-0 no-underline !text-ink hover:bg-white', 'bg-[#FCF5F1]' => ! $n->sudah_dibaca])>
                <span class="w-10 h-10 rounded-xl bg-terracotta-soft flex items-center justify-center shrink-0"><x-icon name="bell" size="20" stroke="#9C4A33" /></span>
                <div class="flex-auto">
                    <div class="text-sm font-bold">{{ $n->judul }}</div>
                    <div class="text-[13px] text-muted">{{ $n->pesan }}</div>
                </div>
                <div class="text-xs text-muted whitespace-nowrap">{{ $n->created_at->diffForHumans() }}</div>
                @if (! $n->sudah_dibaca)
                    <span class="w-2 h-2 rounded-full bg-[#C2410C] shrink-0 mt-1.5"></span>
                @endif
            </a>
        @empty
            <div class="p-5"><x-kosong>Belum ada notifikasi.</x-kosong></div>
        @endforelse
    </section>
</x-layouts.admin>
