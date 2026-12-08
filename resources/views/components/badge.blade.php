@props(['variant' => 'neutral'])

@php
    $variants = [
        'neutral' => 'border-border-control text-text',
        'muted' => 'border-border-subtle text-text-muted',
        'success' => 'border-success/50 text-success',
        'danger' => 'border-danger/50 text-danger',
        'accent' => 'border-accent/50 text-accent',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-badge border bg-surface px-2 py-0.5 text-xs font-medium '.($variants[$variant] ?? $variants['neutral'])]) }}>
    {{ $slot }}
</span>
