@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-2xl font-bold">Room {{ $room->number }}</h1>
                        <p class="text-gray-600">{{ $room->type->name ?? 'N/A' }}</p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('hotel.rooms.edit', $room) }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg font-medium">
                            Edit
                        </a>
                        @if($room->status === 'available' && $room->is_active)
                            <a href="{{ route('hotel.reservations.create', ['room_id' => $room->id]) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                                Book Now
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Room Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h2 class="text-lg font-semibold mb-4">Room Information</h2>
                        <div class="space-y-3">
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Status:</span>
                                @php
                                    $statusColors = [
                                        'available' => 'bg-green-100 text-green-800',
                                        'occupied' => 'bg-red-100 text-red-800',
                                        'cleaning' => 'bg-yellow-100 text-yellow-800',
                                        'maintenance' => 'bg-gray-100 text-gray-800',
                                        'reserved' => 'bg-blue-100 text-blue-800',
                                    ];
                                @endphp
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$room->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($room->status) }}
                                </span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Floor:</span>
                                <span class="font-medium">{{ $room->floor ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Room Type:</span>
                                <span class="font-medium">{{ $room->type->name ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Base Price:</span>
                                <span class="font-medium">₹{{ number_format($room->type->base_price ?? 0, 2) }}/night</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Current Price:</span>
                                <span class="font-medium">₹{{ number_format($room->price ?? $room->type->base_price ?? 0, 2) }}/night</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Active:</span>
                                <span class="font-medium">{{ $room->is_active ? 'Yes' : 'No' }}</span>
                            </div>
                            @if($room->notes)
                                <div class="border-b pb-2">
                                    <span class="text-gray-600 block mb-1">Notes:</span>
                                    <p class="text-gray-800">{{ $room->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold mb-4">Room Type Details</h2>
                        @if($room->type)
                            <div class="space-y-3">
                                <div class="flex justify-between border-b pb-2">
                                    <span class="text-gray-600">Capacity:</span>
                                    <span class="font-medium">{{ $room->type->capacity }} guests</span>
                                </div>
                                @if($room->type->description)
                                    <div class="border-b pb-2">
                                        <span class="text-gray-600 block mb-1">Description:</span>
                                        <p class="text-gray-800">{{ $room->type->description }}</p>
                                    </div>
                                @endif
                                @if($room->type->amenities && is_array($room->type->amenities))
                                    <div class="border-b pb-2">
                                        <span class="text-gray-600 block mb-1">Amenities:</span>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($room->type->amenities as $amenity)
                                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm">
                                                    {{ $amenity }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-gray-500">No room type assigned.</p>
                        @endif
                    </div>
                </div>

                <!-- Current Reservation -->
                @if($room->activeReservation)
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold mb-4">Current Reservation</h2>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-medium">{{ $room->activeReservation->guest->name }}</p>
                                    <p class="text-sm text-gray-600">
                                        Check-in: {{ $room->activeReservation->check_in->format('M d, Y') }} •
                                        Check-out: {{ $room->activeReservation->check_out->format('M d, Y') }}
                                    </p>
                                </div>
                                <a href="{{ route('hotel.reservations.show', $room->activeReservation) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                    View Reservation →
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Recent Reservations -->
                @if($room->reservations->count() > 0)
                    <div>
                        <h2 class="text-lg font-semibold mb-4">Recent Reservations</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dates</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($room->reservations->take(5) as $reservation)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-medium">{{ $reservation->guest->name }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div>{{ $reservation->check_in->format('M d') }} - {{ $reservation->check_out->format('M d, Y') }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                                        'confirmed' => 'bg-blue-100 text-blue-800',
                                                        'checked_in' => 'bg-green-100 text-green-800',
                                                        'checked_out' => 'bg-gray-100 text-gray-800',
                                                        'cancelled' => 'bg-red-100 text-red-800',
                                                    ];
                                                @endphp
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$reservation->status] ?? 'bg-gray-100 text-gray-800' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                ₹{{ number_format($reservation->total_amount, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($room->reservations->count() > 5)
                            <div class="mt-4 text-center">
                                <a href="{{ route('hotel.reservations.index', ['search' => $room->number]) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                    View all reservations for this room →
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection