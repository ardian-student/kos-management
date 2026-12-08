@php
    $editing = isset($room) && $room !== null;
    $defaultStatus = old('status', $room?->status?->value ?? \App\Enums\RoomStatus::Tersedia->value);
    $defaultPublic = old('tampil_publik', $room?->tampil_publik ?? true);
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <x-field label="Nama kamar" name="nama" :value="$room?->nama" required maxlength="50" placeholder="Contoh: Kamar 1" />
        <x-field label="Tipe" name="tipe" :value="$room?->tipe" maxlength="50" placeholder="Contoh: Deluxe" hint="Opsional. Kosongkan bila tidak ada tipe." />
    </div>

    <x-field label="Harga per bulan" name="harga_bulanan" type="number" min="1" step="1"
             :value="$room?->harga_bulanan" required
             hint="Tulis angka tanpa titik. Contoh: 750000." />

    <x-select label="Status kamar" name="status" required>
        @foreach (\App\Enums\RoomStatus::cases() as $status)
            <option value="{{ $status->value }}" @selected($defaultStatus === $status->value)>
                {{ $status->label() }}
            </option>
        @endforeach
    </x-select>

    <x-textarea label="Deskripsi" name="deskripsi" :value="$room?->deskripsi" rows="4"
                hint="Opsional. Tampil di halaman detail kamar." />

    <div class="flex items-start gap-3 rounded-card border border-border-subtle bg-surface p-4">
        <input id="tampil_publik" name="tampil_publik" type="checkbox" value="1"
               @checked($defaultPublic)
               class="mt-0.5 h-5 w-5 rounded-sm border border-border-control bg-bg accent-accent">

        <div class="space-y-1">
            <label for="tampil_publik" class="block text-sm font-medium text-text">
                Tampilkan di katalog publik
            </label>
            <p class="text-xs text-text-muted">
                Kamar yang disembunyikan tidak muncul di katalog dan halaman detailnya mengembalikan 404.
            </p>
        </div>
    </div>
</div>
