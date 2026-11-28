@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Rooms</h1>
                    <a href="{{ route('hotel.rooms.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                        + Add Room
                    </a>
                </div>

                <!-- Rooms List -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Floor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price/Night</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($rooms as $room)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap font-medium">
                                        {{ $room->number }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $room->type->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $room->floor ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusColors = [
                                                'available' => 'bg-green-100 text-green-800',
                                                'occupied' => 'bg-red-100 text-red-800',
                                                'cleaning' => 'bg-yellow-100 text-yellow-800',
                                                'maintenance' => 'bg-gray-100 text-gray-800',
                                                'reserved' => 'bg-blue-100 text-blue-800',
                                            ];
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$room->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($room->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        ₹{{ number_format($room->price ?? $room->type->base_price ?? 0, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('hotel.rooms.show', $room) }}" class="text-blue-600 hover:text-blue-800 mr-3">View</a>
                                        <a href="{{ route('hotel.rooms.edit', $room) }}" class="text-green-600 hover:text-green-800 mr-3">Edit</a>
                                        @if($room->status === 'available' && $room->is_active)
                                            <a href="{{ route('hotel.reservations.create', ['room_id' => $room->id]) }}" class="text-purple-600 hover:text-purple-800">Book</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        No rooms found. <a href="{{ route('hotel.rooms.create') }}" class="text-blue-600 hover:text-blue-800">Create the first room</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($rooms->hasPages())
                    <div class="mt-6">
                        {{ $rooms->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection