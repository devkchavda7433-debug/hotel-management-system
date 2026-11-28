<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ __('Guest Portal — Welcome, ') }} {{ Auth::user()->name }} 👋
                </h2>
                <p class="text-xs text-gray-500 mt-1">Manage your room reservations, stay dates, and payment receipts.</p>
            </div>
            <div>
                <a href="{{ route('home') }}#rooms"
                    style="background-color: #d97706; color: #ffffff;"
                    class="bg-amber-600 hover:bg-amber-700 text-white font-semibold text-sm px-4 py-2.5 rounded-lg shadow transition">
                    + Book a New Room
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $user = Auth::user();
        $guest = $user->guest ?? \App\Models\Guest::where('email', $user->email)->first();
        $reservations = $guest ? $guest->reservations()->with(['room.type', 'payments'])->latest()->get() : collect();
        $activeBookings = $reservations->whereIn('status', ['confirmed', 'checked_in'])->count();
        $completedBookings = $reservations->where('status', 'checked_out')->count();
        $totalSpent = $reservations->where('status', '!=', 'cancelled')->sum('paid_amount');
    @endphp

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Quick Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-amber-50 text-amber-600 rounded-xl text-2xl">
                        🛎️
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Active Bookings</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $activeBookings }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl text-2xl">
                        ✅
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Completed Stays</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $completedBookings }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-xl text-2xl">
                        💳
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Paid</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-0.5">₹{{ number_format($totalSpent, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- My Reservations List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">My Reservations</h3>
                        <p class="text-xs text-gray-500">History of all your past and upcoming hotel bookings</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-500 tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5 text-left">Booking ID</th>
                                <th class="px-6 py-3.5 text-left">Room Details</th>
                                <th class="px-6 py-3.5 text-left">Stay Dates</th>
                                <th class="px-6 py-3.5 text-left">Guests</th>
                                <th class="px-6 py-3.5 text-left">Total Amount</th>
                                <th class="px-6 py-3.5 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($reservations as $reservation)
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-amber-700">
                                        #{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="font-bold text-slate-900">Room {{ $reservation->room->number ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500">{{ $reservation->room->type->name ?? 'Standard' }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                        <div class="font-medium">{{ $reservation->check_in->format('M d, Y') }} — {{ $reservation->check_out->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $reservation->duration() }} night(s)</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                        {{ $reservation->num_guests }} Guest(s)
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-slate-900">₹{{ number_format($reservation->total_amount, 2) }}</div>
                                        @if($reservation->balance() > 0)
                                            <div class="text-xs text-red-600 font-medium">Due: ₹{{ number_format($reservation->balance(), 2) }}</div>
                                        @else
                                            <div class="text-xs text-emerald-600 font-medium">Fully Paid ✓</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-amber-100 text-amber-800',
                                                'confirmed' => 'bg-blue-100 text-blue-800',
                                                'checked_in' => 'bg-emerald-100 text-emerald-800',
                                                'checked_out' => 'bg-slate-100 text-slate-800',
                                                'cancelled' => 'bg-rose-100 text-rose-800',
                                            ];
                                        @endphp
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ $statusColors[$reservation->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                        <div class="max-w-sm mx-auto">
                                            <div class="text-4xl mb-3">🏨</div>
                                            <p class="font-bold text-slate-800 text-base mb-1">No Bookings Found</p>
                                            <p class="text-xs text-gray-500 mb-6">You haven't made any hotel reservations yet. Check out our luxury rooms and book your first stay!</p>
                                            <a href="{{ route('home') }}#rooms" class="inline-block bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow transition">
                                                Explore Rooms & Suites →
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Need Help Box -->
            <div class="bg-gradient-to-r from-slate-900 to-amber-950 text-white p-6 sm:p-8 rounded-2xl flex flex-col sm:flex-row justify-between items-center gap-6">
                <div>
                    <h4 class="text-lg font-bold font-serif mb-1">Need to modify or cancel your booking?</h4>
                    <p class="text-sm text-slate-300">Contact our 24/7 Front Desk directly with your Booking ID.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="tel:+919800012345" class="bg-white hover:bg-slate-100 text-slate-900 font-bold text-sm px-5 py-2.5 rounded-xl shadow transition whitespace-nowrap">
                        📞 Call +91 98000 12345
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
