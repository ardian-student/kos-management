@extends('layouts.app')

@section('title', 'Pengaturan kos · KosKu')

@section('content')
    <h1 class="text-2xl font-semibold text-text">Pengaturan kos</h1>
    <p class="mt-1 text-sm text-text-muted">
        Nama, alamat, dan nomor WhatsApp dipakai di halaman publik.
    </p>

    @if ($errors->any())
        <x-alert class="mt-6" title="Periksa kembali isian">
            Ada kolom yang belum sesuai. Perbaiki kolom yang ditandai.
        </x-alert>
    @endif

    <form method="POST" action="{{ route('pengaturan.update') }}" class="mt-6 max-w-2xl space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-card border border-border-subtle bg-surface p-5">
            <h2 class="text-lg font-semibold text-text">Profil kos</h2>
            <p class="mt-1 text-sm text-text-muted">Data ini tampil di katalog dan halaman detail kamar.</p>

            <div class="mt-5 space-y-5">
                <x-field label="Nama kos" name="nama" :value="$kos->nama" required maxlength="100" placeholder="[Nama Kos]" />
                <x-textarea label="Alamat" name="alamat" :value="$kos->alamat" rows="3" maxlength="500"
                            placeholder="[Alamat kos]" hint="Tampil di footer halaman publik." />
                <x-textarea label="Deskripsi" name="deskripsi" :value="$kos->deskripsi" rows="4" maxlength="2000"
                            placeholder="[Deskripsi singkat kos]" hint="Opsional. Tampil di halaman katalog." />
            </div>
        </div>

        <div class="rounded-card border border-border-subtle bg-surface p-5">
            <h2 class="text-lg font-semibold text-text">Kontak dan aturan</h2>

            <div class="mt-5 space-y-5">
                <x-field label="Nomor WhatsApp pemilik" name="whatsapp_number" :value="$kos->whatsapp_number" maxlength="20"
                         placeholder="[Nomor WhatsApp]"
                         hint="Format 08, 628, atau +62 diterima. Tombol pesan di katalog memakai nomor ini." />

                @if ($kos->whatsapp_number)
                    <p class="text-sm text-text-muted">
                        Nomor tersimpan: <span class="font-mono text-text">{{ $kos->whatsapp_number }}</span>
                    </p>
                @endif

                <x-textarea label="Aturan kos" name="aturan_kos" :value="$kos->aturan_kos" rows="5" maxlength="2000"
                            placeholder="[Aturan kos]" hint="Satu aturan per baris. Tampil di halaman detail kamar." />

                <x-field label="Tautan peta" name="peta_url" type="url" :value="$kos->peta_url" maxlength="500"
                         placeholder="https://maps.example.com/..." hint="Opsional. Tautan lokasi kos." />
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            <x-button type="submit">Simpan pengaturan</x-button>
            <x-button :href="route('dashboard')" variant="secondary">Batal</x-button>
        </div>
    </form>
@endsection
