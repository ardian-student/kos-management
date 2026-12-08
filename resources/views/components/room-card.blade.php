@props(['room', 'kos'])

@php
    $photo = $room->photos->first();
    $message = room_whatsapp_message($room);
    $whatsappLink = $kos?->whatsapp_number ? whatsapp_url($kos->whatsapp_number, $message) : null;

    $disabledLabel = match ($room->status) {
        \App\Enums\RoomStatus::Terisi => 'Kamar sedang terisi',
        \App\Enums\RoomStatus::Perawatan => 'Kamar sedang dalam perawatan',
        default => 'Kamar belum bisa dipesan',
    };

    $facilities = $room->facilities->take(3)->pluck('nama_fasilitas');
@endphp

<article class="flex flex-col overflow-hidden rounded-card border border-border-subtle bg-surface">
    <div class="aspect-[4/3] bg-[#181818]">
        @if ($photo)
            <img src="{{ $photo->url() }}"
                 alt="{{ $photo->alt ?: 'Foto '.$room->nama }}"
                 width="800" height="600" loading="lazy" decoding="async"
                 class="h-full w-full object-cover">
        @else
            <span class="flex h-full items-center justify-center text-xs text-text-muted">[Foto belum tersedia]</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start justify-between gap-3">
            <h2 class="text-xl font-semibold text-text">
                <a href="{{ route('katalog.show', $room) }}" class="hover:text-accent">{{ $room->nama }}</a>
            </h2>

            <x-status-badge :status="$room->status" />
        </div>

        <p class="mt-2 font-mono text-lg tabular-nums text-text">
            {{ format_rupiah($room->harga_bulanan) }}
            <span class="font-sans text-xs font-normal text-text-muted">per bulan</span>
        </p>

        @if ($room->tipe)
            <p class="mt-1 text-sm text-text-muted">Tipe {{ $room->tipe }}</p>
        @endif

        <p class="mt-3 text-sm text-text-muted">
            @if ($facilities->isNotEmpty())
                {{ $facilities->join(' · ') }}
            @else
                Fasilitas belum dicatat.
            @endif
        </p>

        <div class="mt-5 pt-4 ledger-rule">
            @if ($whatsappLink && $room->status->isBookable())
                <x-button :href="$whatsappLink" target="_blank" rel="noopener" class="w-full">
                    <x-icon name="whatsapp" class="h-4 w-4" />
                    Pesan via WhatsApp
                </x-button>
            @elseif ($whatsappLink)
                <x-button disabled class="w-full">{{ $disabledLabel }}</x-button>
            @else
                <p class="text-sm text-text-muted">Pemesanan lewat WhatsApp belum tersedia.</p>
            @endif
        </div>
    </div>
</article>
