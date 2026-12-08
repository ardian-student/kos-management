@extends('layouts.app')

@section('title', 'Tagihan · KosKu')

@section('content')
    <h1 class="text-2xl font-semibold text-text">Tagihan</h1>
    <p class="mt-1 text-sm text-text-muted">
        Tagihan bulanan dan status pembayarannya.
    </p>

    <div class="mt-6">
        @if ($invoices->isEmpty())
            <x-state.empty
                title="Belum ada tagihan."
                description="Tagihan dibuat otomatis untuk setiap penghuni aktif setelah modul tagihan tersedia." />
        @else
            <div class="overflow-x-auto rounded-card border border-border-subtle">
                <table class="w-full min-w-[780px] text-sm">
                    <caption class="sr-only">Daftar tagihan</caption>
                    <thead>
                        <tr class="border-b border-border-subtle bg-surface text-left text-xs font-medium text-text-muted">
                            <th scope="col" class="px-4 py-3">Penghuni</th>
                            <th scope="col" class="px-4 py-3">Kamar</th>
                            <th scope="col" class="px-4 py-3">Periode</th>
                            <th scope="col" class="px-4 py-3 text-right">Jatuh tempo</th>
                            <th scope="col" class="px-4 py-3 text-right">Jumlah</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle bg-bg">
                        @foreach ($invoices as $invoice)
                            <tr class="transition-ui hover:bg-surface-hover">
                                <td class="px-4 py-3 font-medium text-text">{{ $invoice->occupancy?->tenant?->nama ?: '[Nama Penghuni]' }}</td>
                                <td class="px-4 py-3 text-text-muted">{{ $invoice->occupancy?->room?->nama ?: '-' }}</td>
                                <td class="px-4 py-3 font-mono tabular-nums text-text-muted">{{ $invoice->periode }}</td>
                                <td class="px-4 py-3 text-right font-mono tabular-nums text-text-muted">{{ format_tanggal($invoice->jatuh_tempo) }}</td>
                                <td class="px-4 py-3 text-right font-mono tabular-nums text-text">{{ format_rupiah($invoice->jumlah_tagihan) }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$invoice->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$invoices" />
        @endif
    </div>
@endsection
