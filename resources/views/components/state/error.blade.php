@props(['message' => 'Data tidak bisa dimuat.', 'retryUrl' => null, 'retryLabel' => 'Coba lagi'])

<div {{ $attributes->merge(['class' => 'rounded-card border border-danger/60 border-l-4 border-l-danger bg-danger-surface p-6']) }}>
    <div class="flex items-start gap-3">
        <x-icon name="warning" class="mt-0.5 h-5 w-5 shrink-0 text-danger" />
        <div class="space-y-2">
            <p class="text-base font-semibold text-danger">Data gagal dimuat</p>
            <p class="text-sm text-text">{{ $message }}</p>

            @if ($retryUrl)
                <x-button :href="$retryUrl" variant="secondary" class="mt-2">
                    {{ $retryLabel }}
                </x-button>
            @endif

            {{ $slot }}
        </div>
    </div>
</div>
