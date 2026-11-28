<?php

namespace Database\Factories;

use App\Models\Housekeeping;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Housekeeping>
 */
class HousekeepingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'status' => fake()->randomElement(['clean', 'dirty', 'cleaning', 'inspection']),
            'assigned_to' => User::factory()->nullable(),
            'notes' => fake()->optional()->sentence(),
            'cleaned_at' => fake()->optional()->dateTimeBetween('-7 days'),
            'inspected_at' => fake()->optional()->dateTimeBetween('-7 days'),
        ];
    }
}