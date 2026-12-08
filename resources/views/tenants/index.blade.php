@extends('layouts.app')

@section('title', 'Penghuni · KosKu')

@section('content')
    <h1 class="text-2xl font-semibold text-text">Penghuni</h1>
    <p class="mt-1 text-sm text-text-muted">
        Data penghuni aktif dan yang sudah keluar.
    </p>

    <div class="mt-6">
        @if ($tenants->isEmpty())
            <x-state.empty
                title="Belum ada penghuni."
                description="Penambahan penghuni belum tersedia di versi ini. Data akan muncul di sini setelah penghuni pertama tercatat." />
        @else
            <div class="overflow-x-auto rounded-card border border-border-subtle">
                <table class="w-full min-w-[720px] text-sm">
                    <caption class="sr-only">Daftar penghuni</caption>
                    <thead>
                        <tr class="border-b border-border-subtle bg-surface text-left text-xs font-medium text-text-muted">
                            <th scope="col" class="px-4 py-3">Nama</th>
                            <th scope="col" class="px-4 py-3">Kamar</th>
                            <th scope="col" class="px-4 py-3">Nomor WhatsApp</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle bg-bg">
                        @foreach ($tenants as $tenant)
                            <tr class="transition-ui hover:bg-surface-hover">
                                <td class="px-4 py-3 font-medium text-text">{{ $tenant->nama }}</td>
                                <td class="px-4 py-3 text-text-muted">{{ $tenant->activeOccupancy?->room?->nama ?: 'Belum ditempatkan' }}</td>
                                <td class="px-4 py-3 font-mono tabular-nums text-text-muted">{{ $tenant->no_whatsapp }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$tenant->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$tenants" />
        @endif
    </div>
@endsection
