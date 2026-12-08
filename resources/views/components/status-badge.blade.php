@props(['status'])

@php
    $icon = match (true) {
        $status instanceof \App\Enums\RoomStatus => match ($status) {
            \App\Enums\RoomStatus::Tersedia => 'check',
            \App\Enums\RoomStatus::Terisi => 'user',
            \App\Enums\RoomStatus::Perawatan => 'wrench',
        },
        $status instanceof \App\Enums\InvoiceStatus => match ($status) {
            \App\Enums\InvoiceStatus::Lunas => 'check',
            \App\Enums\InvoiceStatus::Menunggak => 'warning',
            default => 'receipt',
        },
        default => match ($status) {
            \App\Enums\TenantStatus::Aktif => 'check',
            \App\Enums\TenantStatus::Keluar => 'user',
        },
    };
@endphp

<x-badge :variant="$status->badgeVariant()">
    <x-icon :name="$icon" class="h-3.5 w-3.5" />
    {{ $status->label() }}
</x-badge>
