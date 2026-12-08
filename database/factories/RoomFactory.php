<?php

namespace Database\Factories;

use App\Enums\RoomStatus;
use App\Models\Kos;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        return [
            'kos_id' => Kos::factory(),
            'nama' => 'Kamar '.fake()->unique()->numberBetween(1, 999),
            'tipe' => fake()->randomElement(['Standar', 'Deluxe', 'Balkon']),
            'harga_bulanan' => fake()->randomElement([650000, 750000, 900000, 1250000]),
            'deskripsi' => fake()->sentence(10),
            'status' => RoomStatus::Tersedia,
            'tampil_publik' => true,
        ];
    }

    public function terisi(): static
    {
        return $this->state(fn () => ['status' => RoomStatus::Terisi]);
    }

    public function perawatan(): static
    {
        return $this->state(fn () => ['status' => RoomStatus::Perawatan]);
    }

    public function tersembunyi(): static
    {
        return $this->state(fn () => ['tampil_publik' => false]);
    }
}
