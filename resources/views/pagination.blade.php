@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3 text-sm" aria-label="Halaman">
        <span class="text-muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="btn btn-kecil btn-garis opacity-50">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-kecil btn-garis">Sebelumnya</a>
            @endif
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-kecil btn-garis">Berikutnya</a>
            @else
                <span class="btn btn-kecil btn-garis opacity-50">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
