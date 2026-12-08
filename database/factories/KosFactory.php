<?php

namespace Database\Factories;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kos>
 */
class KosFactory extends Factory
{
    protected $model = Kos::class;

    public function definition(): array
    {
        return [
            'owner_id' => User::factory(),
            'nama' => 'Kos '.fake()->streetName(),
            'alamat' => fake()->address(),
            'deskripsi' => fake()->sentence(12),
            'whatsapp_number' => '628'.fake()->numerify('##########'),
            'aturan_kos' => "Jam tamu sampai pukul 22.00.\nDilarang membawa hewan peliharaan.",
            'peta_url' => null,
        ];
    }
}
