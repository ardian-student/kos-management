@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

@php
    $base = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-control px-4 py-2 text-sm font-medium transition-ui';

    $variants = [
        'primary' => 'border border-accent bg-accent text-accent-ink hover:bg-accent/90 active:bg-accent/80',
        'secondary' => 'border border-border-control bg-surface text-text hover:bg-surface-hover',
        'danger' => 'border border-danger bg-transparent text-danger hover:bg-danger-surface',
        'ghost' => 'border border-transparent bg-transparent text-text-muted hover:bg-surface-hover hover:text-text',
    ];

    $disabled = $attributes->has('disabled') || $attributes->get('aria-disabled') === 'true';

    $classes = $base.' '.($disabled
        ? 'border border-border-subtle bg-surface text-text-muted'
        : ($variants[$variant] ?? $variants['primary']));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
