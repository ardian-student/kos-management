<?php

namespace Database\Factories;

use App\Models\Occupancy;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Occupancy>
 */
class OccupancyFactory extends Factory
{
    protected $model = Occupancy::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'room_id' => Room::factory(),
            'tanggal_masuk' => now()->startOfMonth()->toDateString(),
            'tanggal_keluar' => null,
            'tanggal_jatuh_tempo' => now()->startOfMonth()->addDays(9)->toDateString(),
            'harga_disepakati' => null,
            'aktif' => true,
        ];
    }
}
