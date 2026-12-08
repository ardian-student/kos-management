@props(['label' => 'Memuat data.', 'rows' => 4])

<div {{ $attributes->merge(['class' => 'space-y-3']) }} role="status" aria-live="polite">
    <p class="text-sm text-text-muted">{{ $label }}</p>

    <div class="overflow-hidden rounded-card border border-border-subtle bg-surface">
        @for ($i = 0; $i < $rows; $i++)
            <div class="flex items-center gap-4 border-b border-border-subtle px-5 py-4 last:border-b-0">
                <div class="h-3 w-1/4 rounded-sm bg-border-subtle"></div>
                <div class="h-3 w-1/3 rounded-sm bg-border-subtle"></div>
                <div class="h-3 w-16 rounded-sm bg-border-subtle"></div>
            </div>
        @endfor
    </div>
</div>
