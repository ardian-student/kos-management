@extends('layouts.app')

@section('title', 'Laporan · KosKu')

@section('content')
    <h1 class="text-2xl font-semibold text-text">Laporan</h1>
    <p class="mt-1 text-sm text-text-muted">
        Rekap pemasukan bulanan.
    </p>

    <div class="mt-6">
        <x-state.empty
            title="Laporan pemasukan belum tersedia."
            description="Laporan akan berisi data setelah tagihan dan pembayaran tercatat, dan halaman ini dibangun setelah modul pembayaran selesai." />
    </div>
@endsection
