@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold">Room Categories & Types</h1>
                        <p class="text-gray-600">Manage room configurations, capacities, and base rates</p>
                    </div>
                    <a href="{{ route('hotel.room-types.create') }}"
                       style="background-color: #2563eb; color: #ffffff;"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium shadow">
                        + Add Room Type
                    </a>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($roomTypes as $type)
                        <div class="border rounded-lg overflow-hidden p-5 bg-white shadow-sm hover:shadow-md transition">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h2 class="text-xl font-bold">{{ $type->name }}</h2>
                                    <p class="text-sm text-gray-500">Max Capacity: {{ $type->capacity }} guests</p>
                                </div>
                                <span class="text-lg font-extrabold text-blue-600">₹{{ number_format($type->base_price, 2) }}<span class="text-xs text-gray-500 font-normal">/night</span></span>
                            </div>

                            <p class="text-gray-600 text-sm mb-4">{{ $type->description ?? 'No description provided.' }}</p>

                            @if($type->amenities && is_array($type->amenities))
                                <div class="flex flex-wrap gap-1 mb-4">
                                    @foreach($type->amenities as $amenity)
                                        <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">
                                            {{ $amenity }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="border-t pt-3 flex justify-between items-center text-sm">
                                <span class="text-gray-500">{{ $type->rooms_count ?? $type->rooms()->count() }} room(s) assigned</span>
                                <div class="space-x-2">
                                    <a href="{{ route('hotel.room-types.edit', $type) }}" class="text-blue-600 hover:underline font-medium">Edit</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-8 text-center text-gray-500">
                            No room types found.
                        </div>
                    @endforelse
                </div>

                @if($roomTypes->hasPages())
                    <div class="mt-6">
                        {{ $roomTypes->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
