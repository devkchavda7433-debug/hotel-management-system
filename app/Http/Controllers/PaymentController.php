<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    /**
     * Store a new payment for a reservation.
     */
    public function store(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:999999',
            'method' => 'required|in:cash,credit_card,debit_card,bank_transfer,other',
            'payer_name' => 'nullable|string|max:255',
            'transaction_id' => 'nullable|string|max:255|unique:payments,transaction_id',
            'notes' => 'nullable|string|max:500',
        ]);

        // Don't allow payment on cancelled or checked_out reservations
        if (in_array($reservation->status, ['cancelled', 'checked_out'])) {
            return back()->with('error', 'Cannot add payment to a ' . str_replace('_', ' ', $reservation->status) . ' reservation.');
        }

        // Check if payment exceeds balance
        $balance = $reservation->balance();
        if ($validated['amount'] > $balance) {
            return back()->withInput()
                ->with('error', 'Payment amount (₹' . number_format($validated['amount'], 2) . ') exceeds the remaining balance (₹' . number_format($balance, 2) . ').');
        }

        $validated['reservation_id'] = $reservation->id;
        $validated['status'] = 'completed';
        $validated['created_by'] = auth()->id();

        Payment::create($validated);

        // Update paid_amount on reservation
        $reservation->update([
            'paid_amount' => $reservation->totalPaid(),
        ]);

        return back()->with('success', 'Payment of ₹' . number_format($validated['amount'], 2) . ' recorded successfully.');
    }
}
