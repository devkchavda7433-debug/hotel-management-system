<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Payment;
use App\Models\Housekeeping;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HotelDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo users
        $users = [
            [
                'name' => 'Hotel Admin',
                'email' => 'admin@hotel.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
            [
                'name' => 'Front Desk Staff',
                'email' => 'staff@hotel.com',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ],
            [
                'name' => 'Demo Guest',
                'email' => 'guest@hotel.com',
                'password' => Hash::make('password'),
                'role' => 'guest',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }

        // Create room types
        $roomTypes = [
            [
                'name' => 'Standard Room',
                'slug' => 'standard-room',
                'description' => 'Comfortable room with basic amenities.',
                'capacity' => 2,
                'base_price' => 1499.00,
                'amenities' => ['WiFi', 'TV', 'AC', 'Private Bathroom'],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Deluxe Room',
                'slug' => 'deluxe-room',
                'description' => 'Spacious room with extra comfort features.',
                'capacity' => 3,
                'base_price' => 2999.00,
                'amenities' => ['WiFi', 'TV', 'AC', 'Private Bathroom', 'Mini Fridge', 'Coffee Maker'],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Executive Suite',
                'slug' => 'executive-suite',
                'description' => 'Luxurious suite with separate living area.',
                'capacity' => 4,
                'base_price' => 4999.00,
                'amenities' => ['WiFi', 'TV', 'AC', 'Private Bathroom', 'Mini Fridge', 'Coffee Maker', 'Balcony', 'Work Desk'],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Family Room',
                'slug' => 'family-room',
                'description' => 'Large room suitable for families.',
                'capacity' => 5,
                'base_price' => 3999.00,
                'amenities' => ['WiFi', 'TV', 'AC', 'Private Bathroom', 'Mini Fridge', 'Coffee Maker', 'Extra Beds'],
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($roomTypes as $typeData) {
            RoomType::updateOrCreate(
                ['slug' => $typeData['slug']],
                $typeData
            );
        }

        // Create rooms
        $rooms = [];
        $roomTypeIds = RoomType::pluck('id')->toArray();

        // Standard rooms (101-110)
        for ($i = 101; $i <= 110; $i++) {
            $rooms[] = [
                'room_type_id' => $roomTypeIds[0], // Standard
                'number' => (string)$i,
                'floor' => 1,
                'status' => 'available',
                'price' => null, // Use room type base price
                'is_active' => true,
            ];
        }

        // Deluxe rooms (201-208)
        for ($i = 201; $i <= 208; $i++) {
            $rooms[] = [
                'room_type_id' => $roomTypeIds[1], // Deluxe
                'number' => (string)$i,
                'floor' => 2,
                'status' => 'available',
                'price' => null,
                'is_active' => true,
            ];
        }

        // Executive suites (301-303)
        for ($i = 301; $i <= 303; $i++) {
            $rooms[] = [
                'room_type_id' => $roomTypeIds[2], // Executive
                'number' => (string)$i,
                'floor' => 3,
                'status' => 'available',
                'price' => null,
                'is_active' => true,
            ];
        }

        // Family rooms (401-403)
        for ($i = 401; $i <= 403; $i++) {
            $rooms[] = [
                'room_type_id' => $roomTypeIds[3], // Family
                'number' => (string)$i,
                'floor' => 4,
                'status' => 'available',
                'price' => null,
                'is_active' => true,
            ];
        }

        // Mark some rooms as occupied, cleaning, or maintenance
        $rooms[2]['status'] = 'occupied'; // 103
        $rooms[5]['status'] = 'cleaning'; // 106
        $rooms[12]['status'] = 'maintenance'; // 203
        $rooms[18]['status'] = 'reserved'; // 302

        foreach ($rooms as $roomData) {
            Room::updateOrCreate(
                ['number' => $roomData['number']],
                $roomData
            );
        }

        // Create some guests
        $guests = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'phone' => '+1-555-0123',
                'document_type' => 'passport',
                'document_number' => 'P1234567',
                'nationality' => 'USA',
                'notes' => 'Frequent guest, prefers high floor.',
            ],
            [
                'name' => 'Maria Garcia',
                'email' => 'maria.garcia@example.com',
                'phone' => '+1-555-0124',
                'document_type' => 'national_id',
                'document_number' => 'NID789012',
                'nationality' => 'Spain',
                'notes' => 'Vegetarian breakfast requested.',
            ],
            [
                'name' => 'David Chen',
                'email' => 'david.chen@example.com',
                'phone' => '+1-555-0125',
                'document_type' => 'driver_license',
                'document_number' => 'DL456789',
                'nationality' => 'Canada',
                'notes' => 'Business traveler.',
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@example.com',
                'phone' => '+1-555-0126',
                'document_type' => 'passport',
                'document_number' => 'P8901234',
                'nationality' => 'UK',
                'notes' => 'Honeymoon stay.',
            ],
        ];

        foreach ($guests as $guestData) {
            Guest::updateOrCreate(
                ['email' => $guestData['email']],
                $guestData
            );
        }

        // Create some reservations
        $guestIds = Guest::pluck('id')->toArray();
        $roomIds = Room::pluck('id')->toArray();
        $adminId = User::where('email', 'admin@hotel.com')->first()->id;

        $reservations = [
            [
                'guest_id' => $guestIds[0],
                'room_id' => $roomIds[0], // 101
                'check_in' => now()->subDays(2)->format('Y-m-d'),
                'check_out' => now()->addDays(2)->format('Y-m-d'),
                'num_guests' => 2,
                'room_price' => 1499.00,
                'total_amount' => 5996.00, // 4 nights
                'paid_amount' => 5996.00,
                'status' => 'checked_in',
                'created_by' => $adminId,
                'checked_in_at' => now()->subDays(2),
            ],
            [
                'guest_id' => $guestIds[1],
                'room_id' => $roomIds[1], // 102
                'check_in' => now()->addDays(1)->format('Y-m-d'),
                'check_out' => now()->addDays(5)->format('Y-m-d'),
                'num_guests' => 1,
                'room_price' => 1499.00,
                'total_amount' => 5996.00, // 4 nights
                'paid_amount' => 2998.00,
                'status' => 'confirmed',
                'created_by' => $adminId,
            ],
            [
                'guest_id' => $guestIds[2],
                'room_id' => $roomIds[7], // 108
                'check_in' => now()->subDays(5)->format('Y-m-d'),
                'check_out' => now()->subDays(1)->format('Y-m-d'),
                'num_guests' => 3,
                'room_price' => 2999.00,
                'total_amount' => 11996.00, // 4 nights
                'paid_amount' => 11996.00,
                'status' => 'checked_out',
                'created_by' => $adminId,
                'checked_in_at' => now()->subDays(5),
                'checked_out_at' => now()->subDays(1),
            ],
        ];

        foreach ($reservations as $reservationData) {
            $createdReservation = Reservation::updateOrCreate(
                [
                    'guest_id' => $reservationData['guest_id'],
                    'room_id' => $reservationData['room_id'],
                    'check_in' => $reservationData['check_in'],
                ],
                $reservationData
            );

            // Create sample payment if paid
            if ($createdReservation->paid_amount > 0) {
                Payment::updateOrCreate(
                    [
                        'reservation_id' => $createdReservation->id,
                        'transaction_id' => 'TXN-IND-' . str_pad($createdReservation->id, 5, '0', STR_PAD_LEFT),
                    ],
                    [
                        'amount' => $createdReservation->paid_amount,
                        'method' => 'bank_transfer',
                        'payer_name' => $createdReservation->guest->name,
                        'status' => 'completed',
                        'created_by' => $adminId,
                        'created_at' => now(),
                    ]
                );
            }
        }

        // Create housekeeping records
        $allRoomIds = Room::pluck('id')->toArray();
        $staffId = User::where('email', 'staff@hotel.com')->first()->id;

        foreach ($allRoomIds as $roomId) {
            $statuses = ['clean', 'dirty', 'cleaning'];
            Housekeeping::updateOrCreate(
                ['room_id' => $roomId],
                [
                    'status' => $statuses[array_rand($statuses)],
                    'assigned_to' => rand(0, 1) ? $staffId : null,
                    'cleaned_at' => rand(0, 1) ? now()->subHours(rand(1, 12)) : null,
                ]
            );
        }

        $this->command->info('Hotel demo data seeded successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('  Admin: admin@hotel.com / password');
        $this->command->info('  Staff: staff@hotel.com / password');
        $this->command->info('  Guest: guest@hotel.com / password');
    }
}
