@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-2xl font-bold">{{ $guest->name }}</h1>
                        <p class="text-gray-600">Guest ID: #{{ $guest->id }}</p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('hotel.guests.edit', $guest) }}"
                           class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg font-medium">
                            Edit Guest
                        </a>
                        <a href="{{ route('hotel.reservations.create', ['guest_id' => $guest->id]) }}"
                           style="background-color: #2563eb; color: #ffffff;"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                            + Book Reservation
                        </a>
                    </div>
                </div>

                <!-- Guest Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h2 class="text-lg font-semibold mb-4 border-b pb-2">Contact Information</h2>
                        <div class="space-y-3">
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Email:</span>
                                <span class="font-medium">{{ $guest->email ?? 'Not provided' }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Phone:</span>
                                <span class="font-medium">{{ $guest->phone ?? 'Not provided' }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Nationality:</span>
                                <span class="font-medium">{{ $guest->nationality ?? 'Not provided' }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Registered:</span>
                                <span class="font-medium">{{ $guest->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold mb-4 border-b pb-2">Document & Notes</h2>
                        <div class="space-y-3">
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Document Type:</span>
                                <span class="font-medium">{{ $guest->document_type ? ucfirst(str_replace('_', ' ', $guest->document_type)) : 'Not provided' }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Document Number:</span>
                                <span class="font-medium">{{ $guest->document_number ?? 'Not provided' }}</span>
                            </div>
                            @if($guest->notes)
                                <div class="border-b pb-2">
                                    <span class="text-gray-600 block mb-1">Notes:</span>
                                    <p class="text-gray-800">{{ $guest->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Reservation History -->
                <div>
                    <h2 class="text-lg font-semibold mb-4 border-b pb-2">Reservation History</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Res #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Room</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check In / Out</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($guest->reservations as $reservation)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap font-medium">#{{ str_pad($reservation->id, 5, '0', STR_PAD_LEFT) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $reservation->room->number ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $reservation->check_in->format('M d, Y') }} - {{ $reservation->check_out->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 font-semibold">
                                                {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-medium">₹{{ number_format($reservation->total_amount, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('hotel.reservations.show', $reservation) }}" class="text-blue-600 hover:text-blue-800 font-medium">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                            No reservations found for this guest.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t">
                    <a href="{{ route('hotel.guests.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        ← Back to Guests List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
