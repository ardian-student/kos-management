@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" class="mt-6 flex flex-wrap items-center justify-between gap-3 text-sm">
        <p class="text-text-muted">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </p>

        <div class="flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="inline-flex min-h-11 items-center gap-1 rounded-control border border-border-subtle px-3 text-text-muted" aria-disabled="true">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex min-h-11 items-center gap-1 rounded-control border border-border-control px-3 text-text hover:bg-surface-hover" rel="prev">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex min-h-11 items-center gap-1 rounded-control border border-border-control px-3 text-text hover:bg-surface-hover" rel="next">
                    Berikutnya
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            @else
                <span class="inline-flex min-h-11 items-center gap-1 rounded-control border border-border-subtle px-3 text-text-muted" aria-disabled="true">
                    Berikutnya
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
