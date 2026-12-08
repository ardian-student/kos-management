@extends('layouts.app')

@section('title', 'Ubah '.$room->nama.' · KosKu')

@section('content')
    <nav aria-label="Breadcrumb" class="text-sm">
        <a href="{{ route('kamar.index') }}" class="text-text-muted hover:text-text">Kamar</a>
        <span class="px-2 text-text-muted" aria-hidden="true">/</span>
        <span class="text-text">{{ $room->nama }}</span>
    </nav>

    <h1 class="mt-2 text-2xl font-semibold text-text">Ubah {{ $room->nama }}</h1>
    <p class="mt-1 text-sm text-text-muted">
        Perubahan langsung berlaku di katalog publik bila kamar ditampilkan.
    </p>

    @if ($errors->any())
        <x-alert class="mt-6" title="Periksa kembali isian">
            Ada kolom yang belum sesuai. Perbaiki kolom yang ditandai.
        </x-alert>
    @endif

    <form method="POST" action="{{ route('kamar.update', $room) }}" class="mt-6 max-w-2xl rounded-card border border-border-subtle bg-surface p-5">
        @csrf
        @method('PUT')

        @include('rooms._form', ['room' => $room])

        <div class="mt-6 flex flex-wrap gap-2">
            <x-button type="submit">Simpan perubahan</x-button>
            <x-button :href="route('kamar.index')" variant="secondary">Batal</x-button>
        </div>
    </form>
@endsection
