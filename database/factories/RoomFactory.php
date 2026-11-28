<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $counter = 1;

        return [
            'room_type_id' => RoomType::factory(),
            'number' => str_pad((string) $counter, 3, '0', STR_PAD_LEFT),
            'floor' => fake()->numberBetween(1, 10),
            'status' => fake()->randomElement(['available', 'occupied', 'cleaning', 'maintenance', 'reserved']),
            'price' => fake()->randomFloat(2, 80, 500),
            'notes' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }
}