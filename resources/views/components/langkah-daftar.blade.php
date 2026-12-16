@props(['aktif'])
<div class="grid grid-cols-3 gap-2">
    @foreach (['Data diri', 'Jadwal survei', 'Selesai'] as $i => $label)
        <div class="flex flex-col gap-1.5">
            <span @class(['h-1.5 rounded-[3px]', 'bg-terracotta' => $i < $aktif, 'bg-line-strong' => $i >= $aktif])></span>
            <span @class(['text-[13px] font-bold', 'text-terracotta' => $i < $aktif, 'text-muted' => $i >= $aktif])>{{ $label }}</span>
        </div>
    @endforeach
</div>
