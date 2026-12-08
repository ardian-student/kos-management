@extends('layouts.public')

@section('title', $room->nama.' · '.($kos?->nama ?: 'KosKu'))

@section('content')
    @php
        $photo = $room->photos->first();
        $message = room_whatsapp_message($room);
        $whatsappLink = $kos?->whatsapp_number ? whatsapp_url($kos->whatsapp_number, $message) : null;

        $disabledLabel = match ($room->status) {
            \App\Enums\RoomStatus::Terisi => 'Kamar sedang terisi',
            \App\Enums\RoomStatus::Perawatan => 'Kamar sedang dalam perawatan',
            default => 'Kamar belum bisa dipesan',
        };
    @endphp

    <nav aria-label="Breadcrumb" class="text-sm">
        <a href="{{ route('katalog') }}" class="inline-flex min-h-11 items-center text-text-muted hover:text-text">
            <x-icon name="chevron-left" class="mr-1 h-4 w-4" />
            Katalog kamar
        </a>
    </nav>

    <div class="mt-2 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold text-text sm:text-3xl">{{ $room->nama }}</h1>
            <p class="mt-1 text-sm text-text-muted">
                @if ($room->tipe)
                    Tipe {{ $room->tipe }}
                @endif
                @if ($room->tipe && $kos?->alamat)
                    <span aria-hidden="true"> · </span>
                @endif
                {{ $kos?->alamat }}
            </p>
        </div>

        <x-status-badge :status="$room->status" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
        <div class="aspect-[4/3] overflow-hidden rounded-card border border-border-subtle bg-[#181818]">
            @if ($photo)
                <img src="{{ $photo->url() }}"
                     alt="{{ $photo->alt ?: 'Foto '.$room->nama }}"
                     width="1200" height="900" fetchpriority="high" decoding="async"
                     class="h-full w-full object-cover">
            @else
                <span class="flex h-full items-center justify-center text-sm text-text-muted">[Foto belum tersedia]</span>
            @endif
        </div>

        <aside class="h-fit rounded-card border border-border-subtle bg-surface p-5 lg:sticky lg:top-6">
            <p class="text-sm text-text-muted">Harga sewa</p>
            <p class="mt-1 font-mono text-3xl font-bold tabular-nums text-text">
                {{ format_rupiah($room->harga_bulanan) }}
            </p>
            <p class="text-sm text-text-muted">per bulan</p>

            <div class="mt-5">
                @if ($whatsappLink && $room->status->isBookable())
                    <x-button :href="$whatsappLink" target="_blank" rel="noopener" class="w-full">
                        <x-icon name="whatsapp" class="h-4 w-4" />
                        Pesan via WhatsApp
                    </x-button>
                    <p class="mt-3 text-xs text-text-muted">
                        WhatsApp terbuka dengan pesan yang sudah diisi nama kamar ini.
                    </p>
                @elseif ($whatsappLink)
                    <x-button disabled class="w-full">{{ $disabledLabel }}</x-button>
                    <p class="mt-3 text-xs text-text-muted">
                        Kamar ini belum bisa dipesan. Hubungi pemilik untuk menanyakan kamar lain.
                    </p>
                @else
                    <p class="text-sm text-text-muted">Pemesanan lewat WhatsApp belum tersedia.</p>
                @endif
            </div>
        </aside>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-card border border-border-subtle bg-surface p-5">
            <h2 class="text-lg font-semibold text-text">Deskripsi kamar</h2>
            <p class="mt-2 whitespace-pre-line text-sm text-text-muted">
                {{ $room->deskripsi ?: 'Deskripsi kamar belum diisi.' }}
            </p>
        </section>

        <section class="rounded-card border border-border-subtle bg-surface p-5">
            <h2 class="text-lg font-semibold text-text">Fasilitas</h2>

            @if ($room->facilities->isEmpty())
                <p class="mt-2 text-sm text-text-muted">Fasilitas kamar belum dicatat.</p>
            @else
                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach ($room->facilities as $facility)
                        <li class="rounded-badge border border-border-subtle px-2 py-1 text-sm text-text">
                            {{ $facility->nama_fasilitas }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="rounded-card border border-border-subtle bg-surface p-5">
            <h2 class="text-lg font-semibold text-text">Aturan kos</h2>
            <p class="mt-2 whitespace-pre-line text-sm text-text-muted">
                {{ $kos?->aturan_kos ?: 'Aturan kos belum diisi.' }}
            </p>
        </section>

        <section class="rounded-card border border-border-subtle bg-surface p-5">
            <h2 class="text-lg font-semibold text-text">Lokasi</h2>
            <p class="mt-2 flex items-start gap-2 text-sm text-text-muted">
                <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0" />
                <span>{{ $kos?->alamat ?: 'Alamat kos belum diisi.' }}</span>
            </p>
        </section>
    </div>
@endsection
