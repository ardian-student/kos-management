<?php

use App\Models\Room;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

if (! function_exists('format_rupiah')) {
    function format_rupiah(int $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }
}

if (! function_exists('format_tanggal')) {
    function format_tanggal(CarbonInterface|string|null $date): string
    {
        if ($date === null || $date === '') {
            return '';
        }

        $parsed = $date instanceof CarbonInterface
            ? $date->copy()
            : CarbonImmutable::parse($date, config('app.timezone'));

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        return $parsed->day.' '.$months[$parsed->month].' '.$parsed->year;
    }
}

if (! function_exists('normalize_whatsapp')) {
    function normalize_whatsapp(?string $number): ?string
    {
        if ($number === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $number);

        if ($digits === null || $digits === '') {
            return null;
        }

        if (str_starts_with($digits, '62')) {
            return $digits;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(string $number, string $message): string
    {
        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }
}

if (! function_exists('room_whatsapp_message')) {
    function room_whatsapp_message(Room $room): string
    {
        // Nama kamar boleh sudah diawali "Kamar", jangan sampai terbaca dua kali.
        $label = preg_match('/^kamar\b/i', $room->nama) === 1 ? $room->nama : 'Kamar '.$room->nama;

        return 'Halo, saya tertarik dengan '.$label.'. Apakah masih tersedia?';
    }
}
