@php
    $noun = $noun ?? 'item';
    $currentPage = $paginator->currentPage();
    $lastPage = $paginator->lastPage();
    $startPage = max(1, $currentPage - 2);
    $endPage = min($lastPage, $currentPage + 2);
@endphp

<nav class="flex flex-wrap items-center justify-between gap-gutter-md border-t border-outline-variant pt-gutter-lg" aria-label="Paginasi">
    <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
        @if ($paginator->total() > 0)
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $noun }}
        @else
            Menampilkan 0 {{ $noun }}
        @endif
    </p>

    @if ($paginator->hasPages())
        <div class="flex items-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant opacity-50" aria-disabled="true" aria-label="Halaman sebelumnya">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="inline-flex h-9 w-9 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface transition-colors duration-150 hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                </a>
            @endif

            @foreach ($paginator->getUrlRange($startPage, $endPage) as $page => $url)
                @if ($page === $currentPage)
                    <span aria-current="page" class="inline-flex h-9 min-w-9 items-center justify-center rounded bg-primary px-3 font-label text-label-lg text-on-primary tabular-nums">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="inline-flex h-9 min-w-9 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-3 font-label text-label-lg text-on-surface tabular-nums transition-colors duration-150 hover:bg-surface-container-low">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="inline-flex h-9 w-9 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface transition-colors duration-150 hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </a>
            @else
                <span class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant opacity-50" aria-disabled="true" aria-label="Halaman berikutnya">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </span>
            @endif
        </div>
    @endif
</nav>
