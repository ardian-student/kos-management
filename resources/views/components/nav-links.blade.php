@php
    $links = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'pattern' => 'dashboard'],
        ['route' => 'kamar.index', 'label' => 'Kamar', 'pattern' => 'kamar.*'],
        ['route' => 'penghuni.index', 'label' => 'Penghuni', 'pattern' => 'penghuni.*'],
        ['route' => 'pembayaran.index', 'label' => 'Tagihan', 'pattern' => 'pembayaran.*'],
        ['route' => 'laporan.index', 'label' => 'Laporan', 'pattern' => 'laporan.*'],
    ];
@endphp

<nav aria-label="Navigasi utama">
    <p class="px-3 text-xs font-medium text-text-muted">Operasional</p>

    <ul class="mt-2 space-y-1">
        @foreach ($links as $link)
            @php $active = request()->routeIs($link['pattern']); @endphp
            <li>
                <a
                    href="{{ route($link['route']) }}"
                    @class([
                        'flex min-h-11 items-center border-l-2 px-3 py-2 text-sm transition-ui',
                        'border-accent bg-surface font-semibold text-accent' => $active,
                        'border-transparent text-text-muted hover:bg-surface-hover hover:text-text' => ! $active,
                    ])
                    @if ($active) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
