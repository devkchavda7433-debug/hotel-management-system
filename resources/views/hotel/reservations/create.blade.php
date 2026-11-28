@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold">New Reservation</h1>
                    <p class="text-gray-600">Create a booking for a guest</p>
                </div>

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('hotel.reservations.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Guest and Room Selection -->
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold border-b pb-2">Booking Information</h2>

                            <div>
                                <label for="guest_id" class="block text-sm font-medium text-gray-700">Select Guest *</label>
                                <select name="guest_id" id="guest_id" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- Choose Guest --</option>
                                    @foreach($guests as $guest)
                                        <option value="{{ $guest->id }}" {{ (old('guest_id', request('guest_id')) == $guest->id) ? 'selected' : '' }}>
                                            {{ $guest->name }} ({{ $guest->email ?? $guest->phone ?? 'ID: #' . $guest->id }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('guest_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">
                                    Need a new guest? <a href="{{ route('hotel.guests.create') }}" class="text-blue-600 underline">Add Guest first</a>
                                </p>
                            </div>

                            <div>
                                <label for="room_id" class="block text-sm font-medium text-gray-700">Select Room *</label>
                                <select name="room_id" id="room_id" required onchange="updatePrice()"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- Choose Available Room --</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}"
                                            data-price="{{ $room->price ?? $room->type->base_price ?? 0 }}"
                                            {{ (old('room_id', request('room_id')) == $room->id) ? 'selected' : '' }}>
                                            Room {{ $room->number }} - {{ $room->type->name ?? 'Standard' }} (₹{{ number_format($room->price ?? $room->type->base_price ?? 0, 2) }}/night)
                                        </option>
                                    @endforeach
                                </select>
                                @error('room_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="num_guests" class="block text-sm font-medium text-gray-700">Number of Guests *</label>
                                <input type="number" name="num_guests" id="num_guests" min="1" max="10" value="{{ old('num_guests', 1) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('num_guests')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Dates and Pricing -->
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold border-b pb-2">Schedule & Pricing</h2>

                            <div>
                                <label for="check_in" class="block text-sm font-medium text-gray-700">Check-in Date *</label>
                                <input type="date" name="check_in" id="check_in" value="{{ old('check_in', date('Y-m-d')) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('check_in')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="check_out" class="block text-sm font-medium text-gray-700">Check-out Date *</label>
                                <input type="date" name="check_out" id="check_out" value="{{ old('check_out', date('Y-m-d', strtotime('+1 day'))) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('check_out')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="room_price" class="block text-sm font-medium text-gray-700">Price per Night (₹) *</label>
                                <input type="number" step="0.01" name="room_price" id="room_price" value="{{ old('room_price', 1499.00) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('room_price')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="special_requests" class="block text-sm font-medium text-gray-700">Special Requests</label>
                                <textarea name="special_requests" id="special_requests" rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('special_requests') }}</textarea>
                                @error('special_requests')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="mt-8 pt-6 border-t flex justify-end items-center space-x-4">
                        <a href="{{ route('hotel.reservations.index') }}"
                           class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg font-medium">
                            Cancel
                        </a>
                        <button type="submit"
                                style="background-color: #2563eb; color: #ffffff;"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
                            Confirm Reservation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updatePrice() {
    const select = document.getElementById('room_id');
    const selected = select.options[select.selectedIndex];
    const price = selected.getAttribute('data-price');
    if (price) {
        document.getElementById('room_price').value = parseFloat(price).toFixed(2);
    }
}
</script>
@endsection
