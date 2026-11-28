<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reservation_id' => Reservation::factory(),
            'amount' => fake()->randomFloat(2, 50, 2000),
            'method' => fake()->randomElement(['cash', 'credit_card', 'debit_card', 'bank_transfer', 'other']),
            'transaction_id' => fake()->optional()->bothify('TXN-##########'),
            'payer_name' => fake()->optional()->name(),
            'status' => fake()->randomElement(['pending', 'completed', 'failed', 'refunded']),
            'notes' => fake()->optional()->sentence(),
            'created_by' => User::factory()->nullable(),
        ];
    }
}