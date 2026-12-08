@extends('layouts.app')

@section('title', 'Dashboard · KosKu')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-text">Dashboard</h1>
            <p class="mt-1 text-sm text-text-muted">
                Ringkasan kamar dan tagihan bulan ini, {{ format_tanggal(now()) }}.
            </p>
        </div>

        <x-button :href="route('kamar.create')">
            <x-icon name="plus" class="h-4 w-4" />
            Tambah kamar
        </x-button>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-card border border-border-subtle bg-surface p-5">
            <p class="text-sm text-text-muted">Kamar terisi</p>
            <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-text">
                {{ $occupiedRooms }}<span class="text-base font-normal text-text-muted"> / {{ $totalRooms }}</span>
            </p>
            <p class="mt-1 text-xs text-text-muted">Dari total kamar yang terdaftar.</p>
        </div>

        <div class="rounded-card border border-border-subtle bg-surface p-5">
            <p class="text-sm text-text-muted">Kamar tersedia</p>
            <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-accent">{{ $availableRooms }}</p>
            <p class="mt-1 text-xs text-text-muted">Siap ditawarkan ke calon penyewa.</p>
        </div>

        <div class="rounded-card border border-border-subtle bg-surface p-5">
            <p class="text-sm text-text-muted">Tagihan belum lunas bulan ini</p>
            <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-text">{{ $unpaidInvoices }}</p>
            <p class="mt-1 text-xs text-text-muted">Tagihan yang belum dibayar penuh.</p>
        </div>
    </div>

    @if ($totalRooms === 0)
        <x-state.empty class="mt-6"
            title="Belum ada kamar."
            description="Tambahkan kamar pertama supaya ringkasan ini berisi data nyata.">
            <x-button :href="route('kamar.create')">Tambah kamar</x-button>
        </x-state.empty>
    @endif

    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <a href="{{ route('kamar.index') }}" class="rounded-card border border-border-subtle bg-surface p-5 transition-ui hover:bg-surface-hover">
            <p class="text-base font-semibold text-text">Kelola kamar</p>
            <p class="mt-1 text-sm text-text-muted">Ubah harga, status, dan tampilan kamar di katalog publik.</p>
        </a>

        <a href="{{ route('pengaturan.edit') }}" class="rounded-card border border-border-subtle bg-surface p-5 transition-ui hover:bg-surface-hover">
            <p class="text-base font-semibold text-text">Lengkapi profil kos</p>
            <p class="mt-1 text-sm text-text-muted">Nama, alamat, dan nomor WhatsApp dipakai di halaman publik.</p>
        </a>
    </div>
@endsection
