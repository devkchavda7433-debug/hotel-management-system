<?php

namespace Database\Factories;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkIn = fake()->dateTimeBetween('-30 days', '+30 days');

        return [
            'guest_id' => Guest::factory(),
            'room_id' => Room::factory(),
            'check_in' => $checkIn,
            'check_out' => $checkIn->modify('+'.fake()->numberBetween(1, 7).' days'),
            'num_guests' => fake()->numberBetween(1, 4),
            'room_price' => fake()->randomFloat(2, 1200, 6000),
            'total_amount' => fake()->randomFloat(2, 1200, 25000),
            'paid_amount' => 0,
            'status' => fake()->randomElement(['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled']),
            'special_requests' => fake()->optional()->sentence(),
            'created_by' => User::factory()->nullable(),
            'checked_in_at' => null,
            'checked_out_at' => null,
        ];
    }
}