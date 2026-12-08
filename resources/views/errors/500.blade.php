@extends('layouts.error')

@section('title', 'Terjadi kesalahan · KosKu')

@section('content')
    <p class="text-sm font-medium text-text-muted">500</p>
    <h1 class="mt-2 text-2xl font-semibold text-text">Terjadi kesalahan di server</h1>
    <p class="mt-3 text-sm text-text-muted">
        Halaman gagal dimuat. Coba muat ulang beberapa saat lagi.
    </p>

    <x-button :href="route('katalog')" class="mt-6">
        Kembali ke katalog
    </x-button>
@endsection
