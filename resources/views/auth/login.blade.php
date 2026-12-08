@extends('layouts.guest')

@section('title', 'Masuk pemilik · KosKu')

@section('content')
    <h1 class="text-2xl font-semibold text-text">Masuk sebagai pemilik</h1>
    <p class="mt-2 text-sm text-text-muted">
        Gunakan email dan kata sandi akun pemilik kos.
    </p>

    @if ($errors->any())
        <x-alert class="mt-6" title="Tidak bisa masuk">
            {{ $errors->first() }}
        </x-alert>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
        @csrf

        <x-field label="Email" name="email" type="email" required autocomplete="username" placeholder="nama@contoh.com" />
        <x-field label="Kata sandi" name="password" type="password" required autocomplete="current-password" />

        <x-button type="submit" class="w-full">Masuk</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-text-muted">
        <a href="{{ route('katalog') }}" class="text-text underline underline-offset-4 hover:text-accent">
            Lihat katalog kamar
        </a>
    </p>
@endsection
