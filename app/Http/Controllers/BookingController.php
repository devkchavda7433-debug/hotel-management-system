<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Show the public online room booking page.
     */
    public function create(Request $request): View
    {
        $roomTypes = RoomType::where('is_active', true)->orderBy('base_price')->get();
        $selectedRoomTypeId = $request->input('room_type_id', $roomTypes->first()?->id);

        $checkIn = $request->input('check_in', date('Y-m-d'));
        $checkOut = $request->input('check_out', date('Y-m-d', strtotime('+1 day')));
        $numGuests = $request->input('num_guests', 1);

        return view('booking.create', compact('roomTypes', 'selectedRoomTypeId', 'checkIn', 'checkOut', 'numGuests'));
    }

    /**
     * Store and process online booking with payment.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'num_guests' => 'required|integer|min:1|max:10',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'document_type' => 'nullable|string|in:aadhaar,pan,passport,driving_license,voter_id',
            'document_number' => 'nullable|string|max:50',
            'special_requests' => 'nullable|string|max:500',
            'payment_method' => 'required|in:upi,credit_card,debit_card,netbanking,pay_at_hotel',
            'upi_id' => 'nullable|required_if:payment_method,upi|string|max:100',
            'card_number' => 'nullable|required_if:payment_method,credit_card,debit_card|string',
            'card_name' => 'nullable|required_if:payment_method,credit_card,debit_card|string',
            'password' => 'nullable|string|min:6',
        ]);

        $checkIn = $validated['check_in'];
        $checkOut = $validated['check_out'];
        $roomType = RoomType::findOrFail($validated['room_type_id']);

        // 1. Find an available room of this room type
        $availableRoom = Room::where('room_type_id', $roomType->id)
            ->where('is_active', true)
            ->whereDoesntHave('reservations', function ($q) use ($checkIn, $checkOut) {
                $q->whereIn('status', ['confirmed', 'checked_in'])
                  ->where(function ($sub) use ($checkIn, $checkOut) {
                      $sub->whereBetween('check_in', [$checkIn, $checkOut])
                          ->orWhereBetween('check_out', [$checkIn, $checkOut])
                          ->orWhere(function ($q2) use ($checkIn, $checkOut) {
                              $q2->where('check_in', '<=', $checkIn)
                                 ->where('check_out', '>=', $checkOut);
                          });
                  });
            })
            ->first();

        if (!$availableRoom) {
            return back()->withInput()->with('error', 'Sorry, all rooms of type "' . $roomType->name . '" are fully booked for the selected dates. Please choose another date or room type.');
        }

        // 2. Calculate duration and pricing
        $duration = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));
        $roomPrice = $availableRoom->price ?? $roomType->base_price;
        $totalAmount = $roomPrice * $duration;

        // 3. Handle User Account (find existing or create new)
        $user = Auth::user();
        if (!$user) {
            $user = User::where('email', $validated['email'])->first();
            if (!$user) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password'] ?? 'password123'),
                    'role' => User::ROLE_GUEST,
                ]);
            }
            Auth::login($user);
        }

        // 4. Handle Guest Profile
        $guest = Guest::updateOrCreate(
            ['email' => $validated['email']],
            [
                'user_id' => $user->id,
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'document_type' => $validated['document_type'] ?? 'aadhaar',
                'document_number' => $validated['document_number'] ?? null,
                'nationality' => 'India',
            ]
        );

        // 5. Create Reservation & Payment in transaction
        $isOnlinePayment = in_array($validated['payment_method'], ['upi', 'credit_card', 'debit_card', 'netbanking']);
        $paidAmount = $isOnlinePayment ? $totalAmount : 0;

        $reservation = DB::transaction(function () use ($guest, $availableRoom, $validated, $duration, $roomPrice, $totalAmount, $paidAmount, $user, $isOnlinePayment) {
            $res = Reservation::create([
                'guest_id' => $guest->id,
                'room_id' => $availableRoom->id,
                'check_in' => $validated['check_in'],
                'check_out' => $validated['check_out'],
                'num_guests' => $validated['num_guests'],
                'room_price' => $roomPrice,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'status' => Reservation::STATUS_CONFIRMED,
                'special_requests' => $validated['special_requests'],
                'created_by' => $user->id,
            ]);

            // Mark room reserved
            $availableRoom->update(['status' => Room::STATUS_RESERVED]);

            // If paid online, record payment transaction
            if ($isOnlinePayment) {
                $methodMap = [
                    'upi' => 'bank_transfer',
                    'credit_card' => 'credit_card',
                    'debit_card' => 'debit_card',
                    'netbanking' => 'bank_transfer',
                ];

                $method = $methodMap[$validated['payment_method']] ?? 'other';
                $txnPrefix = strtoupper($validated['payment_method']);
                $txnId = 'TXN-' . $txnPrefix . '-' . strtoupper(Str::random(8));

                Payment::create([
                    'reservation_id' => $res->id,
                    'amount' => $totalAmount,
                    'method' => $method,
                    'transaction_id' => $txnId,
                    'payer_name' => $guest->name,
                    'status' => 'completed',
                    'notes' => 'Online payment via ' . strtoupper(str_replace('_', ' ', $validated['payment_method'])),
                    'created_by' => $user->id,
                ]);
            }

            return $res;
        });

        return redirect()->route('booking.confirmation', $reservation->id)
            ->with('success', 'Your reservation has been confirmed successfully!');
    }

    /**
     * Show booking confirmation and receipt.
     */
    public function confirmation(Reservation $reservation): View
    {
        $reservation->load(['guest', 'room.type', 'payments']);
        return view('booking.confirmation', compact('reservation'));
    }
}
