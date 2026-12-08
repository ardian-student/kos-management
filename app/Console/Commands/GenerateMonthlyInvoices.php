<?php

namespace App\Console\Commands;

use App\Enums\InvoiceStatus;
use App\Models\Occupancy;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'invoices:generate {--periode= : Periode dengan format YYYY-MM, default bulan berjalan}';

    protected $description = 'Buat tagihan bulanan untuk setiap hunian aktif tanpa membuat duplikat.';

    public function handle(): int
    {
        $periode = $this->option('periode') ?: now()->format('Y-m');

        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode) !== 1) {
            $this->error('Periode harus memakai format YYYY-MM, contoh 2026-12.');

            return self::FAILURE;
        }

        $created = 0;
        $skipped = 0;

        Occupancy::query()
            ->where('aktif', true)
            ->with('room')
            ->chunkById(100, function ($occupancies) use ($periode, &$created, &$skipped): void {
                foreach ($occupancies as $occupancy) {
                    if ($occupancy->invoices()->where('periode', $periode)->exists()) {
                        $skipped++;

                        continue;
                    }

                    try {
                        $occupancy->invoices()->create([
                            'periode' => $periode,
                            'jumlah_tagihan' => $occupancy->harga_disepakati ?? $occupancy->room->harga_bulanan,
                            'jatuh_tempo' => $this->dueDate($periode, $occupancy),
                            'status' => InvoiceStatus::BelumBayar,
                        ]);

                        $created++;
                    } catch (QueryException) {
                        // Unique index (occupancy_id, periode) menangkap balapan dua proses.
                        $skipped++;
                    }
                }
            });

        $this->info('Tagihan periode '.$periode.': '.$created.' dibuat, '.$skipped.' dilewati.');

        return self::SUCCESS;
    }

    private function dueDate(string $periode, Occupancy $occupancy): string
    {
        $month = CarbonImmutable::createFromFormat('Y-m-d', $periode.'-01');
        $day = min($occupancy->tanggal_jatuh_tempo->day, $month->daysInMonth);

        return $month->day($day)->toDateString();
    }
}
