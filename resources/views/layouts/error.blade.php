<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'KosKu')</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-bg px-4 py-10 text-text">
    <main id="konten" class="w-full max-w-lg">
        <a href="{{ route('katalog') }}" class="mb-6 block text-center text-lg font-semibold text-text">
            KosKu
        </a>

        <div class="rounded-card border border-border-subtle bg-surface p-8 text-center">
            @yield('content')
        </div>
    </main>
</body>
</html>
