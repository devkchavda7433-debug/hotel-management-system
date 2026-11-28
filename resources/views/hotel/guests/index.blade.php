@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Guests</h1>
                    <a href="{{ route('hotel.guests.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                        + Add Guest
                    </a>
                </div>

                <!-- Search -->
                <div class="mb-6 bg-gray-50 p-4 rounded-lg">
                    <form method="GET" class="flex items-end gap-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, phone, document #" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Document Type</label>
                            <select name="document_type" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All</option>
                                <option value="passport" {{ request('document_type') === 'passport' ? 'selected' : '' }}>Passport</option>
                                <option value="national_id" {{ request('document_type') === 'national_id' ? 'selected' : '' }}>National ID</option>
                                <option value="driver_license" {{ request('document_type') === 'driver_license' ? 'selected' : '' }}>Driver License</option>
                                <option value="other" {{ request('document_type') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg font-medium">
                                Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Guests Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nationality</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reservations</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($guests as $guest)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium">{{ $guest->name }}</div>
                                        <div class="text-sm text-gray-500">ID: {{ $guest->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-gray-900">{{ $guest->email ?? 'No email' }}</div>
                                        <div class="text-sm text-gray-500">{{ $guest->phone ?? 'No phone' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($guest->document_type && $guest->document_number)
                                            <div class="text-sm">
                                                <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $guest->document_type)) }}</span>
                                                <div class="text-gray-500">{{ $guest->document_number }}</div>
                                            </div>
                                        @else
                                            <span class="text-gray-500">Not provided</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $guest->nationality ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-center">
                                            <span class="font-medium">{{ $guest->reservations->count() }}</span>
                                            <div class="text-sm text-gray-500">total</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('hotel.guests.show', $guest) }}" class="text-blue-600 hover:text-blue-800 mr-3">View</a>
                                        <a href="{{ route('hotel.guests.edit', $guest) }}" class="text-green-600 hover:text-green-800 mr-3">Edit</a>
                                        <a href="{{ route('hotel.reservations.create', ['guest_id' => $guest->id]) }}" class="text-purple-600 hover:text-purple-800">New Reservation</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        No guests found. <a href="{{ route('hotel.guests.create') }}" class="text-blue-600 hover:text-blue-800">Create the first guest</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($guests->hasPages())
                    <div class="mt-6">
                        {{ $guests->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection