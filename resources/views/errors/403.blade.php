@extends('layouts.error')

@section('title', 'Akses ditolak · KosKu')

@section('content')
    <p class="text-sm font-medium text-text-muted">403</p>
    <h1 class="mt-2 text-2xl font-semibold text-text">Akses ditolak</h1>
    <p class="mt-3 text-sm text-text-muted">
        Halaman ini hanya bisa dibuka oleh pemilik kos yang sudah masuk.
    </p>

    <x-button :href="route('dashboard')" class="mt-6">
        Ke dashboard
    </x-button>
@endsection
