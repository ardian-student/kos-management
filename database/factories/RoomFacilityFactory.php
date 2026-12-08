<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomFacility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomFacility>
 */
class RoomFacilityFactory extends Factory
{
    protected $model = RoomFacility::class;

    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'nama_fasilitas' => fake()->randomElement(['AC', 'Kamar mandi dalam', 'WiFi', 'Lemari', 'Meja belajar']),
        ];
    }
}
