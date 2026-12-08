<?php

namespace Database\Factories;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\Occupancy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'occupancy_id' => Occupancy::factory(),
            'periode' => now()->format('Y-m'),
            'jumlah_tagihan' => 750000,
            'jatuh_tempo' => now()->startOfMonth()->addDays(9)->toDateString(),
            'status' => InvoiceStatus::BelumBayar,
        ];
    }
}
