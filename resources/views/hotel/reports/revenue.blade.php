@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold">Revenue Report</h1>
                    <p class="text-gray-600">Track earnings, incoming transactions, and payments</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="p-5 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-xs font-semibold uppercase text-blue-700">Today's Revenue</p>
                        <p class="text-3xl font-extrabold text-blue-900 mt-1">₹{{ number_format($todayRevenue, 2) }}</p>
                    </div>
                    <div class="p-5 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-xs font-semibold uppercase text-green-700">This Month's Revenue</p>
                        <p class="text-3xl font-extrabold text-green-900 mt-1">₹{{ number_format($thisMonthRevenue, 2) }}</p>
                    </div>
                    <div class="p-5 bg-purple-50 border border-purple-200 rounded-lg">
                        <p class="text-xs font-semibold uppercase text-purple-700">All-Time Total Revenue</p>
                        <p class="text-3xl font-extrabold text-purple-900 mt-1">₹{{ number_format($totalRevenue, 2) }}</p>
                    </div>
                </div>

                <h2 class="text-lg font-bold mb-4">Payment Transactions</h2>
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transaction ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Guest</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentPayments as $payment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-sm">
                                        {{ $payment->transaction_id ?? ('TXN-' . str_pad($payment->id, 5, '0', STR_PAD_LEFT)) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium">
                                        {{ $payment->reservation->guest->name ?? 'Guest #' . $payment->reservation->guest_id }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap capitalize text-sm">
                                        {{ str_replace('_', ' ', $payment->method) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-bold text-green-700">
                                        ₹{{ number_format($payment->amount, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full font-semibold {{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $payment->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        No payment records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($recentPayments->hasPages())
                    <div class="mt-6">
                        {{ $recentPayments->links() }}
                    </div>
                @endif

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
