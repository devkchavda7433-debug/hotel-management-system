@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-900 overflow-hidden shadow-2xl rounded-2xl border border-slate-800">
            <div class="p-8 text-white">
                <h1 class="text-3xl sm:text-4xl font-extrabold font-serif mb-8 tracking-tight">Hotel Management Dashboard</h1>

                <!-- Stats Overview -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-500/20 rounded-lg mr-4">
                                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-blue-400 font-medium">Total Rooms</p>
                                <p class="text-2xl font-bold text-white">{{ \App\Models\Room::count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('hotel.rooms.index') }}" class="text-blue-400 hover:text-blue-300 text-sm font-medium">
                                View all rooms →
                            </a>
                        </div>
                    </div>

                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                        <div class="flex items-center">
                            <div class="p-3 bg-emerald-500/20 rounded-lg mr-4">
                                <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-emerald-400 font-medium">Available Rooms</p>
                                <p class="text-2xl font-bold text-white">{{ \App\Models\Room::where('status', 'available')->where('is_active', true)->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('hotel.rooms.index', ['available' => true]) }}" class="text-emerald-400 hover:text-emerald-300 text-sm font-medium">
                                View available →
                            </a>
                        </div>
                    </div>

                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                        <div class="flex items-center">
                            <div class="p-3 bg-purple-500/20 rounded-lg mr-4">
                                <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-purple-400 font-medium">Active Guests</p>
                                <p class="text-2xl font-bold text-white">
                                    {{ \App\Models\Reservation::whereIn('status', ['confirmed', 'checked_in'])->count() }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('hotel.reservations.index', ['status' => 'checked_in']) }}" class="text-purple-400 hover:text-purple-300 text-sm font-medium">
                                View checked-in →
                            </a>
                        </div>
                    </div>

                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                        <div class="flex items-center">
                            <div class="p-3 bg-amber-500/20 rounded-lg mr-4">
                                <svg class="w-8 h-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402 2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-amber-400 font-medium">Today's Revenue</p>
                                <p class="text-2xl font-bold text-white">
                                    ₹{{ number_format(\App\Models\Payment::whereDate('created_at', today())->sum('amount'), 2) }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('hotel.reports.revenue') }}" class="text-amber-400 hover:text-amber-300 text-sm font-medium">
                                View revenue →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mb-8">
                    <h2 class="text-xl sm:text-2xl font-bold font-serif mb-6 tracking-tight">Quick Actions</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <a href="{{ route('hotel.reservations.create') }}" class="bg-white text-slate-900 rounded-xl p-6 hover:bg-amber-50 transition-all shadow-sm border border-slate-700">
                            <div class="flex items-center">
                                <div class="p-2 bg-blue-100 rounded-lg mr-3">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium">New Reservation</p>
                                    <p class="text-sm text-slate-500">Book a room for a guest</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('hotel.guests.create') }}" class="bg-white text-slate-900 rounded-xl p-6 hover:bg-amber-50 transition-all shadow-sm border border-slate-700">
                            <div class="flex items-center">
                                <div class="p-2 bg-emerald-100 rounded-lg mr-3">
                                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium">Add Guest</p>
                                    <p class="text-sm text-slate-500">Create new guest profile</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('hotel.rooms.create') }}" class="bg-white text-slate-900 rounded-xl p-6 hover:bg-amber-50 transition-all shadow-sm border border-slate-700">
                            <div class="flex items-center">
                                <div class="p-2 bg-purple-100 rounded-lg mr-3">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium">Add Room</p>
                                    <p class="text-sm text-slate-500">Register a new room</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Recent Reservations -->
                <div>
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                        <h2 class="text-xl sm:text-2xl font-bold font-serif tracking-tight">Recent Reservations</h2>
                        <a href="{{ route('hotel.reservations.index') }}" class="text-amber-400 hover:text-amber-300 font-medium">
                            View all →
                        </a>
                    </div>

                    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-700">
                                <thead class="bg-slate-800/50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Guest</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Room</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Check In/Out</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white/5 divide-y divide-slate-700">
                                    @forelse(\App\Models\Reservation::with(['guest', 'room'])->latest()->limit(5)->get() as $reservation)
                                        <tr class="hover:bg-slate-700/30 transition">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-medium text-white">{{ $reservation->guest->name }}</div>
                                                <div class="text-sm text-slate-400">{{ $reservation->guest->email ?? 'No email' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-medium text-white">{{ $reservation->room->number }}</div>
                                                <div class="text-sm text-slate-400">{{ $reservation->room->type->name ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-white">{{ $reservation->check_in->format('M d, Y') }}</div>
                                                <div class="text-sm text-slate-400">{{ $reservation->check_out->format('M d, Y') }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'bg-yellow-500/20 text-yellow-400',
                                                        'confirmed' => 'bg-blue-500/20 text-blue-400',
                                                        'checked_in' => 'bg-emerald-500/20 text-emerald-400',
                                                        'checked_out' => 'bg-slate-500/20 text-slate-400',
                                                        'cancelled' => 'bg-rose-500/20 text-rose-400',
                                                    ];
                                                @endphp
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$reservation->status] ?? 'bg-slate-600 text-slate-300' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                                ₹{{ number_format($reservation->total_amount, 2) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-slate-400">
                                                No reservations found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection