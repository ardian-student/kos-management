<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Katalog kamar · KosKu')</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-bg text-text">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded-control focus:bg-surface focus:px-4 focus:py-3 focus:text-sm focus:font-medium focus:text-text">
        Lewati ke konten utama
    </a>

    <header class="border-b border-border-subtle">
        <div class="mx-auto flex min-h-16 w-full max-w-[1280px] items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('katalog') }}" class="min-w-0 truncate text-lg font-semibold text-text" title="{{ $kos?->nama ?: 'KosKu' }}">
                {{ $kos?->nama ?: 'KosKu' }}
            </a>

            <nav aria-label="Navigasi katalog" class="shrink-0">
                <ul class="flex items-center gap-1">
                    <li>
                        <a href="{{ route('katalog') }}"
                           @if (request()->routeIs('katalog')) aria-current="page" @endif
                           class="inline-flex min-h-11 items-center whitespace-nowrap rounded-control px-2 text-sm font-medium text-text-muted hover:bg-surface-hover hover:text-text sm:px-3">
                            Katalog kamar
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center whitespace-nowrap rounded-control px-2 text-sm text-text-muted hover:bg-surface-hover hover:text-text sm:px-3">
                            Masuk pemilik
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="konten" class="mx-auto w-full max-w-[1280px] flex-1 px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        @yield('content')
    </main>

    <footer class="border-t border-border-subtle">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-3 px-4 py-6 text-sm sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <div class="space-y-1">
                <p class="font-medium text-text">{{ $kos?->nama ?: 'KosKu' }}</p>
                @if ($kos?->alamat)
                    <p class="max-w-prose text-text-muted">{{ $kos->alamat }}</p>
                @endif
            </div>

            <nav aria-label="Navigasi footer">
                <ul class="flex flex-wrap items-center gap-2">
                    <li>
                        <a href="{{ route('katalog') }}" class="inline-flex min-h-11 items-center rounded-control px-3 text-text-muted hover:bg-surface-hover hover:text-text">
                            Katalog kamar
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-control px-3 text-text-muted hover:bg-surface-hover hover:text-text">
                            Masuk pemilik
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </footer>
</body>
</html>
