@props(['title', 'description' => null])

<div {{ $attributes->merge(['class' => 'rounded-card border border-dashed border-border-subtle bg-surface p-8 text-center']) }}>
    <p class="text-base font-semibold text-text">{{ $title }}</p>

    @if ($description)
        <p class="mx-auto mt-2 max-w-prose text-sm text-text-muted">{{ $description }}</p>
    @endif

    @if (! $slot->isEmpty())
        <div class="mt-4 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
