@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold">Occupancy Report</h1>
                        <p class="text-gray-600">Current room status distribution and live occupancy rate</p>
                    </div>
                    <div class="text-right">
                        <span class="text-sm text-gray-500">Live Occupancy Rate</span>
                        <p class="text-3xl font-extrabold text-blue-600">{{ $occupancyRate }}%</p>
                    </div>
                </div>

                <!-- Stats summary -->
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg text-center">
                        <p class="text-xs font-semibold uppercase text-green-700">Available</p>
                        <p class="text-2xl font-bold text-green-900">{{ $availableRooms }}</p>
                    </div>
                    <div class="p-4 bg-red-50 border border-red-200 rounded-lg text-center">
                        <p class="text-xs font-semibold uppercase text-red-700">Occupied</p>
                        <p class="text-2xl font-bold text-red-900">{{ $occupiedRooms }}</p>
                    </div>
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg text-center">
                        <p class="text-xs font-semibold uppercase text-blue-700">Reserved</p>
                        <p class="text-2xl font-bold text-blue-900">{{ $reservedRooms }}</p>
                    </div>
                    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-center">
                        <p class="text-xs font-semibold uppercase text-yellow-700">Cleaning</p>
                        <p class="text-2xl font-bold text-yellow-900">{{ $cleaningRooms }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg text-center">
                        <p class="text-xs font-semibold uppercase text-gray-700">Maintenance</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $maintenanceRooms }}</p>
                    </div>
                </div>

                <!-- Room Grid Status -->
                <h2 class="text-lg font-bold mb-4">Floor & Room Status Matrix</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                    @foreach($rooms as $room)
                        @php
                            $colors = [
                                'available' => 'bg-green-100 text-green-900 border-green-300',
                                'occupied' => 'bg-red-100 text-red-900 border-red-300',
                                'cleaning' => 'bg-yellow-100 text-yellow-900 border-yellow-300',
                                'maintenance' => 'bg-gray-200 text-gray-800 border-gray-400',
                                'reserved' => 'bg-blue-100 text-blue-900 border-blue-300',
                            ];
                        @endphp
                        <div class="border rounded p-3 text-center {{ $colors[$room->status] ?? 'bg-gray-100' }}">
                            <p class="font-bold text-lg">#{{ $room->number }}</p>
                            <p class="text-xs capitalize">{{ $room->status }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 pt-4 border-t">
                    <a href="{{ route('hotel.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        ← Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
