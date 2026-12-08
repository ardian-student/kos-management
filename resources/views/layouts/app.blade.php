<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'KosKu')</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg text-text">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded-control focus:bg-surface focus:px-4 focus:py-3 focus:text-sm focus:font-medium focus:text-text">
        Lewati ke konten utama
    </a>

    <div class="lg:flex lg:min-h-screen">
        <aside class="hidden w-56 shrink-0 border-r border-border-subtle bg-bg px-4 py-6 lg:block">
            <a href="{{ route('dashboard') }}" class="block px-3 text-lg font-semibold text-text">
                KosKu
            </a>

            <div class="mt-8">
                <x-nav-links />
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <div class="flex items-center justify-between border-b border-border-subtle px-4 py-2 lg:hidden">
                <a href="{{ route('dashboard') }}" class="text-base font-semibold text-text">KosKu</a>

                <button type="button" id="menu-button" aria-expanded="false" aria-controls="menu-drawer"
                        class="inline-flex min-h-11 items-center gap-2 rounded-control border border-border-control px-3 text-sm font-medium text-text hover:bg-surface-hover">
                    <x-icon name="menu" class="h-5 w-5" />
                    Menu
                </button>
            </div>

            <header class="hidden items-center justify-between border-b border-border-subtle px-8 py-4 lg:flex">
                <p class="text-sm text-text-muted">
                    {{ $kosProfile?->nama ?: '[Nama Kos]' }}
                </p>

                <div class="flex items-center gap-4">
                    <a href="{{ route('pengaturan.edit') }}" class="text-sm text-text-muted hover:text-text">
                        Pengaturan kos
                    </a>

                    <details class="relative">
                        <summary class="inline-flex min-h-11 list-none items-center gap-2 rounded-control border border-border-control px-3 text-sm font-medium text-text hover:bg-surface-hover">
                            {{ auth()->user()?->name }}
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </summary>

                        <div class="absolute right-0 z-40 mt-2 w-48 rounded-control border border-border-subtle bg-surface p-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex min-h-11 w-full items-center rounded-control px-3 text-left text-sm text-text hover:bg-surface-hover">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </details>
                </div>
            </header>

            <main id="konten" class="mx-auto w-full max-w-[1280px] flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @if (session('status'))
                    <x-alert variant="success" class="mb-6">{{ session('status') }}</x-alert>
                @endif

                @if (session('warning'))
                    <x-alert class="mb-6">{{ session('warning') }}</x-alert>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <div id="menu-drawer" class="fixed inset-0 z-50 lg:hidden" hidden>
        <div class="absolute inset-0 bg-black/70" data-menu-overlay></div>

        <div role="dialog" aria-modal="true" aria-label="Menu navigasi"
             class="absolute inset-y-0 left-0 flex w-72 max-w-[85vw] flex-col overflow-y-auto border-r border-border-subtle bg-surface p-4">
            <div class="flex items-center justify-between">
                <span class="text-lg font-semibold text-text">KosKu</span>

                <button type="button" data-menu-close aria-label="Tutup menu"
                        class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-control border border-border-control text-text hover:bg-surface-hover">
                    <x-icon name="close" class="h-5 w-5" />
                </button>
            </div>

            <div class="mt-8">
                <x-nav-links />
            </div>

            <div class="mt-8 space-y-2 border-t border-border-subtle pt-4">
                <a href="{{ route('pengaturan.edit') }}" class="flex min-h-11 items-center rounded-control px-3 text-sm text-text hover:bg-surface-hover">
                    Pengaturan kos
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-11 w-full items-center rounded-control px-3 text-left text-sm text-text hover:bg-surface-hover">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
