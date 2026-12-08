<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'jumlah' => 750000,
            'tanggal_bayar' => now()->toDateString(),
            'metode' => PaymentMethod::Tunai,
            'catatan' => null,
            'bukti_url' => null,
        ];
    }
}
