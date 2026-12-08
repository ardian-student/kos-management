<?php

namespace Database\Factories;

use App\Enums\TenantStatus;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'no_whatsapp' => '628'.fake()->numerify('##########'),
            'pekerjaan' => fake()->jobTitle(),
            'alamat_asal' => fake()->city(),
            'kontak_darurat' => '628'.fake()->numerify('##########'),
            'status' => TenantStatus::Aktif,
        ];
    }

    public function keluar(): static
    {
        return $this->state(fn () => ['status' => TenantStatus::Keluar]);
    }
}
