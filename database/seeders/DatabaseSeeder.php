<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Clear existing data first
        \App\Models\Payment::query()->delete();
        \App\Models\Reservation::query()->delete();
        \App\Models\Housekeeping::query()->delete();
        \App\Models\Room::query()->delete();
        \App\Models\Guest::query()->delete();
        \App\Models\RoomType::query()->delete();
        \App\Models\User::query()->delete();

        // Seed hotel demo data
        $this->call(HotelDemoSeeder::class);
    }
}
