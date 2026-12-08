@extends('layouts.public')

@section('title', 'Katalog kamar · '.($kos?->nama ?: 'KosKu'))

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-semibold text-text sm:text-3xl">Katalog kamar</h1>
        <p class="mt-2 text-sm text-text-muted sm:text-base">
            {{ $kos?->deskripsi ?: 'Pilih kamar, lalu hubungi pemilik lewat WhatsApp untuk menanyakan ketersediaan.' }}
        </p>
    </div>

    <div class="mt-8">
        @if ($loadError)
            <x-state.error
                message="Katalog kamar gagal dimuat. Periksa koneksi lalu muat ulang halaman ini."
                :retryUrl="route('katalog')" />
        @elseif ($rooms->isEmpty())
            <x-state.empty
                title="Belum ada kamar di katalog."
                description="Pemilik belum menampilkan kamar untuk disewakan. Coba buka halaman ini lagi nanti." />
        @else
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($rooms as $room)
                    <x-room-card :room="$room" :kos="$kos" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
