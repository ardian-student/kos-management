@extends('layouts.app')

@section('title', 'Tambah kamar · KosKu')

@section('content')
    <nav aria-label="Breadcrumb" class="text-sm">
        <a href="{{ route('kamar.index') }}" class="text-text-muted hover:text-text">Kamar</a>
        <span class="px-2 text-text-muted" aria-hidden="true">/</span>
        <span class="text-text">Tambah</span>
    </nav>

    <h1 class="mt-2 text-2xl font-semibold text-text">Tambah kamar</h1>
    <p class="mt-1 text-sm text-text-muted">
        Isi data kamar. Nominal disimpan dalam rupiah.
    </p>

    @if ($errors->any())
        <x-alert class="mt-6" title="Periksa kembali isian">
            Ada kolom yang belum sesuai. Perbaiki kolom yang ditandai.
        </x-alert>
    @endif

    <form method="POST" action="{{ route('kamar.store') }}" class="mt-6 max-w-2xl rounded-card border border-border-subtle bg-surface p-5">
        @csrf

        @include('rooms._form', ['room' => null])

        <div class="mt-6 flex flex-wrap gap-2">
            <x-button type="submit">Simpan kamar</x-button>
            <x-button :href="route('kamar.index')" variant="secondary">Batal</x-button>
        </div>
    </form>
@endsection
