<?php

namespace Database\Factories;

use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RoomType>
 */
class RoomTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'description' => fake()->optional()->sentence(),
            'capacity' => fake()->numberBetween(1, 6),
            'base_price' => fake()->randomFloat(2, 1000, 8000),
            'amenities' => fake()->randomElements(['WiFi', 'TV', 'AC', 'Private Bathroom', 'Mini Fridge', 'Coffee Maker', 'Balcony', 'Work Desk', 'Extra Beds']),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}