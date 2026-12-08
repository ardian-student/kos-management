@props(['label', 'name', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null])

@php
    $id = $name;
    $hasError = $errors->has($name);
    $describedBy = collect([
        $hint ? $id.'-hint' : null,
        $hasError ? $id.'-error' : null,
    ])->filter()->implode(' ');
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    <label for="{{ $id }}" class="block text-sm font-medium text-text">
        {{ $label }}@if ($required)<span class="text-danger" aria-hidden="true"> *</span>@endif
    </label>

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @if ($required) required aria-required="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($hasError) aria-invalid="true" @endif
        {{ $attributes->except('class')->merge(['class' => 'block min-h-11 w-full rounded-control border bg-bg px-3 py-2 text-sm text-text placeholder:text-text-muted '.($hasError ? 'border-danger' : 'border-border-control')]) }}
    />

    @if ($hint)
        <p id="{{ $id }}-hint" class="text-xs text-text-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="text-sm text-danger">{{ $message }}</p>
    @enderror
</div>
