@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-2xl font-bold">Reservation #{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}</h1>
                        <p class="text-gray-600">Created {{ $reservation->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        @if($reservation->status === 'confirmed')
                            <form action="{{ route('hotel.reservations.check-in', $reservation) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="background-color: #16a34a; color: #ffffff;"
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium shadow">
                                    Check In Guest
                                </button>
                            </form>
                        @endif

                        @if($reservation->status === 'checked_in')
                            <form action="{{ route('hotel.reservations.check-out', $reservation) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="background-color: #9333ea; color: #ffffff;"
                                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium shadow">
                                    Check Out Guest
                                </button>
                            </form>
                        @endif

                        @if(in_array($reservation->status, ['pending', 'confirmed']))
                            <form action="{{ route('hotel.reservations.cancel', $reservation) }}" method="POST" onsubmit="return confirm('Cancel this reservation?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="bg-white border border-red-300 text-red-600 hover:bg-red-50 px-4 py-2 rounded-lg font-medium">
                                    Cancel
                                </button>
                            </form>
                        @endif
                    </div>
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

                <!-- Reservation Details -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Guest Card -->
                    <div class="bg-gray-50 p-5 rounded-lg border border-gray-200">
                        <h2 class="text-sm font-semibold uppercase text-gray-500 mb-3">Guest Information</h2>
                        <p class="text-xl font-bold text-gray-900 mb-1">{{ $reservation->guest->name }}</p>
                        <p class="text-sm text-gray-600 mb-1">Email: {{ $reservation->guest->email ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-600 mb-3">Phone: {{ $reservation->guest->phone ?? 'N/A' }}</p>
                        <a href="{{ route('hotel.guests.show', $reservation->guest) }}" class="text-blue-600 text-sm hover:underline font-medium">
                            View Guest Profile →
                        </a>
                    </div>

                    <!-- Room Card -->
                    <div class="bg-gray-50 p-5 rounded-lg border border-gray-200">
                        <h2 class="text-sm font-semibold uppercase text-gray-500 mb-3">Room Information</h2>
                        <p class="text-xl font-bold text-gray-900 mb-1">Room {{ $reservation->room->number }}</p>
                        <p class="text-sm text-gray-600 mb-1">Type: {{ $reservation->room->type->name ?? 'Standard' }}</p>
                        <p class="text-sm text-gray-600 mb-3">Floor: {{ $reservation->room->floor ?? '1' }}</p>
                        <a href="{{ route('hotel.rooms.show', $reservation->room) }}" class="text-blue-600 text-sm hover:underline font-medium">
                            View Room Details →
                        </a>
                    </div>

                    <!-- Booking Summary Card -->
                    <div class="bg-gray-50 p-5 rounded-lg border border-gray-200">
                        <h2 class="text-sm font-semibold uppercase text-gray-500 mb-3">Booking Status</h2>
                        <div class="mb-2">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'confirmed' => 'bg-blue-100 text-blue-800',
                                    'checked_in' => 'bg-green-100 text-green-800',
                                    'checked_out' => 'bg-gray-100 text-gray-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="px-3 py-1 text-sm font-bold rounded-full {{ $statusColors[$reservation->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">Guests: {{ $reservation->num_guests }}</p>
                        <p class="text-sm text-gray-600">Duration: {{ $reservation->duration() }} night(s)</p>
                    </div>
                </div>

                <!-- Financial & Schedule Details -->
                <div class="border rounded-lg overflow-hidden mb-8">
                    <div class="bg-gray-50 px-6 py-4 border-b">
                        <h2 class="font-semibold text-gray-800">Reservation Breakdown</h2>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Check-in:</span>
                                <span class="font-medium">{{ $reservation->check_in->format('l, M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Check-out:</span>
                                <span class="font-medium">{{ $reservation->check_out->format('l, M d, Y') }}</span>
                            </div>
                            @if($reservation->checked_in_at)
                                <div class="flex justify-between border-b pb-2 text-green-700">
                                    <span>Checked in at:</span>
                                    <span class="font-medium">{{ $reservation->checked_in_at->format('M d, Y h:i A') }}</span>
                                </div>
                            @endif
                            @if($reservation->checked_out_at)
                                <div class="flex justify-between border-b pb-2 text-purple-700">
                                    <span>Checked out at:</span>
                                    <span class="font-medium">{{ $reservation->checked_out_at->format('M d, Y h:i A') }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Rate / Night:</span>
                                <span class="font-medium">₹{{ number_format($reservation->room_price, 2) }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-gray-600">Total Nights:</span>
                                <span class="font-medium">{{ $reservation->duration() }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2 text-lg font-bold">
                                <span>Total Amount:</span>
                                <span>₹{{ number_format($reservation->total_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2 text-green-700">
                                <span>Paid Amount:</span>
                                <span class="font-medium">₹{{ number_format($reservation->totalPaid(), 2) }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2 font-bold {{ $reservation->balance() > 0 ? 'text-red-600' : 'text-green-600' }}">
                                <span>Balance Due:</span>
                                <span>₹{{ number_format(max(0, $reservation->balance()), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payments Section -->
                <div class="border rounded-lg overflow-hidden mb-8">
                    <div class="bg-gray-50 px-6 py-4 border-b flex justify-between items-center">
                        <h2 class="font-semibold text-gray-800">Payment History</h2>
                        @if($reservation->balance() > 0 && !in_array($reservation->status, ['cancelled', 'checked_out']))
                            <button onclick="document.getElementById('payment-modal').classList.remove('hidden')"
                                style="background-color: #2563eb; color: #ffffff;"
                                class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg font-medium shadow">
                                + Record Payment
                            </button>
                        @endif
                    </div>

                    @if($reservation->payments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transaction ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($reservation->payments as $payment)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                                {{ $payment->created_at->format('M d, Y h:i A') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                                ₹{{ number_format($payment->amount, 2) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                                {{ ucfirst(str_replace('_', ' ', $payment->method)) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $payment->transaction_id ?? '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-6 text-center text-gray-500">
                            No payments recorded yet.
                        </div>
                    @endif
                </div>

                <!-- Record Payment Modal -->
                <div id="payment-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 shadow-xl">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold">Record Payment</h3>
                            <button onclick="document.getElementById('payment-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                        </div>

                        <form method="POST" action="{{ route('hotel.payments.store', $reservation) }}">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Amount (₹) *</label>
                                    <input type="number" step="0.01" name="amount" min="0.01" max="{{ $reservation->balance() }}" value="{{ $reservation->balance() }}" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <p class="mt-1 text-xs text-gray-500">Remaining Balance: ₹{{ number_format($reservation->balance(), 2) }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Payment Method *</label>
                                    <select name="method" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="cash">Cash</option>
                                        <option value="bank_transfer">UPI / Net Banking</option>
                                        <option value="credit_card">Credit Card</option>
                                        <option value="debit_card">Debit Card</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Payer Name</label>
                                    <input type="text" name="payer_name" value="{{ $reservation->guest->name }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Transaction ID (Optional)</label>
                                    <input type="text" name="transaction_id" placeholder="e.g. TXN-123456"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Notes</label>
                                    <textarea name="notes" rows="2" placeholder="Optional notes"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end space-x-3">
                                <button type="button" onclick="document.getElementById('payment-modal').classList.add('hidden')"
                                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium">
                                    Cancel
                                </button>
                                <button type="submit"
                                    style="background-color: #16a34a; color: #ffffff;"
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium shadow">
                                    Save Payment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                @if($reservation->special_requests)
                    <div class="mb-8 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                        <h3 class="font-semibold text-amber-800 mb-1">Special Requests:</h3>
                        <p class="text-amber-900">{{ $reservation->special_requests }}</p>
                    </div>
                @endif

                <div class="pt-4 border-t">
                    <a href="{{ route('hotel.reservations.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        ← Back to Reservations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
