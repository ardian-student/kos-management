@extends('layouts.error')

@section('title', 'Halaman tidak ditemukan · KosKu')

@section('content')
    <p class="text-sm font-medium text-text-muted">404</p>
    <h1 class="mt-2 text-2xl font-semibold text-text">Halaman tidak ditemukan</h1>
    <p class="mt-3 text-sm text-text-muted">
        Alamat ini tidak ada atau kamar yang Anda cari sudah tidak ditampilkan.
    </p>

    <x-button :href="route('katalog')" class="mt-6">
        Kembali ke katalog
    </x-button>
@endsection
