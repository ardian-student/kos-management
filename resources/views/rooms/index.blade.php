@extends('layouts.app')

@section('title', 'Kamar · KosKu')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-text">Kamar</h1>
            <p class="mt-1 text-sm text-text-muted">
                Harga, status, dan tampilan kamar di katalog publik.
            </p>
        </div>

        <x-button :href="route('kamar.create')">
            <x-icon name="plus" class="h-4 w-4" />
            Tambah kamar
        </x-button>
    </div>

    <div class="mt-6">
        @if ($rooms->isEmpty())
            <x-state.empty
                title="Belum ada kamar."
                description="Tambahkan kamar pertama untuk mulai mengatur harga dan statusnya.">
                <x-button :href="route('kamar.create')">Tambah kamar</x-button>
            </x-state.empty>
        @else
            <div class="overflow-x-auto rounded-card border border-border-subtle">
                <table class="w-full min-w-[760px] text-sm">
                    <caption class="sr-only">Daftar kamar</caption>
                    <thead>
                        <tr class="border-b border-border-subtle bg-surface text-left text-xs font-medium text-text-muted">
                            <th scope="col" class="px-4 py-3">Nama</th>
                            <th scope="col" class="px-4 py-3">Tipe</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga per bulan</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle bg-bg">
                        @foreach ($rooms as $room)
                            <tr class="transition-ui hover:bg-surface-hover">
                                <td class="px-4 py-3 align-top">
                                    <p class="font-medium text-text">{{ $room->nama }}</p>
                                    <p class="mt-0.5 text-xs text-text-muted">
                                        {{ $room->tampil_publik ? 'Tampil di katalog publik' : 'Disembunyikan dari katalog' }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 align-top text-text-muted">{{ $room->tipe ?: 'Belum diisi' }}</td>
                                <td class="px-4 py-3 text-right align-top font-mono tabular-nums text-text">
                                    {{ format_rupiah($room->harga_bulanan) }}
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <x-status-badge :status="$room->status" />
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('kamar.edit', $room) }}"
                                           class="inline-flex min-h-11 items-center rounded-control border border-border-control px-3 text-sm text-text hover:bg-surface-hover">
                                            Ubah
                                        </a>

                                        @if ($room->active_occupancy_count > 0)
                                            <button type="button" disabled
                                                    class="inline-flex min-h-11 items-center rounded-control border border-border-subtle px-3 text-sm text-text-muted">
                                                Hapus
                                            </button>
                                            <span class="text-xs text-text-muted">Masih ditempati</span>
                                        @else
                                            <form method="POST" action="{{ route('kamar.destroy', $room) }}"
                                                  onsubmit="return confirm('Hapus kamar ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex min-h-11 items-center rounded-control border border-danger px-3 text-sm text-danger hover:bg-danger-surface">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            <tr class="border-b border-border-subtle bg-bg">
                                <td colspan="5" class="px-4 pb-4">
                                    <form method="POST" action="{{ route('kamar.status', $room) }}" class="flex flex-wrap items-end gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <div class="space-y-1">
                                            <label for="status-{{ $room->id }}" class="block text-xs text-text-muted">
                                                Ubah status {{ $room->nama }}
                                            </label>
                                            <select id="status-{{ $room->id }}" name="status"
                                                    class="min-h-11 rounded-control border border-border-control bg-bg px-3 text-sm text-text">
                                                @foreach (\App\Enums\RoomStatus::cases() as $status)
                                                    <option value="{{ $status->value }}" @selected($room->status === $status)>
                                                        {{ $status->label() }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <button type="submit"
                                                class="inline-flex min-h-11 items-center rounded-control border border-border-control px-3 text-sm text-text hover:bg-surface-hover">
                                            Simpan status
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$rooms" />
        @endif
    </div>
@endsection
