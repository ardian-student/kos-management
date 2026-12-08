@props(['variant' => 'danger', 'title' => null])

@php
    $variants = [
        'danger' => 'border-danger/60 border-l-4 border-l-danger bg-danger-surface text-danger',
        'success' => 'border-success/50 border-l-4 border-l-success bg-surface text-success',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-card border p-4 text-sm '.($variants[$variant] ?? $variants['danger'])]) }}
     @if ($variant === 'danger') role="alert" @endif>
    <div class="flex items-start gap-3">
        <x-icon :name="$variant === 'danger' ? 'warning' : 'check-circle'" class="mt-0.5 h-5 w-5 shrink-0" />
        <div class="space-y-1">
            @if ($title)
                <p class="font-semibold">{{ $title }}</p>
            @endif
            <div class="text-text">{{ $slot }}</div>
        </div>
    </div>
</div>
