<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    /**
     * Display a listing of reservations.
     */
    public function index(Request $request): View
    {
        $query = Reservation::with(['guest', 'room.type']);

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter by check-in date range
        if ($from = $request->input('from_date')) {
            $query->whereDate('check_in', '>=', $from);
        }
        if ($to = $request->input('to_date')) {
            $query->whereDate('check_out', '<=', $to);
        }

        // Search by guest name or room number
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('guest', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('room', function ($q2) use ($search) {
                    $q2->where('number', 'like', "%{$search}%");
                });
            });
        }

        $reservations = $query->orderBy('check_in', 'desc')->paginate(20);
        $statuses = Reservation::STATUS_PENDING;

        return view('hotel.reservations.index', compact('reservations', 'statuses'));
    }

    /**
     * Show the form for creating a new reservation.
     */
    public function create(Request $request): View
    {
        $roomId = $request->input('room_id');
        $guestId = $request->input('guest_id');

        $rooms = Room::where('is_active', true)
            ->where('status', 'available')
            ->with('type')
            ->orderBy('number')
            ->get();

        $guests = Guest::orderBy('name')->get();

        $selectedRoom = $roomId ? Room::find($roomId) : null;
        $selectedGuest = $guestId ? Guest::find($guestId) : null;

        return view('hotel.reservations.create', compact('rooms', 'guests', 'selectedRoom', 'selectedGuest'));
    }

    /**
     * Store a newly created reservation in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'num_guests' => 'required|integer|min:1|max:10',
            'room_price' => 'required|numeric|min:0|max:999999',
            'special_requests' => 'nullable|string|max:500',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        // Check room availability
        $conflicting = Reservation::where('room_id', $validated['room_id'])
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('check_in', [$validated['check_in'], $validated['check_out']])
                  ->orWhereBetween('check_out', [$validated['check_in'], $validated['check_out']])
                  ->orWhere(function ($q2) use ($validated) {
                      $q2->where('check_in', '<=', $validated['check_in'])
                         ->where('check_out', '>=', $validated['check_out']);
                  });
            })->exists();

        if ($conflicting) {
            return back()->withInput()
                ->with('error', 'Selected room is not available for the requested dates.');
        }

        $duration = (new \Carbon\Carbon($validated['check_in']))
            ->diffInDays(new \Carbon\Carbon($validated['check_out']));

        $validated['total_amount'] = $validated['room_price'] * $duration;
        $validated['paid_amount'] = 0;
        $validated['status'] = Reservation::STATUS_CONFIRMED;
        $validated['created_by'] = auth()->id();

        DB::transaction(function () use ($validated, $room) {
            $reservation = Reservation::create($validated);
            $room->update(['status' => Room::STATUS_RESERVED]);
        });

        return redirect()->route('hotel.reservations.show', Reservation::latest()->first())
            ->with('success', 'Reservation created successfully.');
    }

    /**
     * Display the specified reservation.
     */
    public function show(Reservation $reservation): View
    {
        $reservation->load(['guest', 'room.type', 'payments', 'creator']);

        return view('hotel.reservations.show', compact('reservation'));
    }

    /**
     * Check in a reservation.
     */
    public function checkIn(Reservation $reservation): RedirectResponse
    {
        if (!$reservation->checkIn()) {
            return back()->with('error', 'Reservation cannot be checked in.');
        }

        return back()->with('success', 'Guest checked in successfully.');
    }

    /**
     * Check out a reservation.
     */
    public function checkOut(Reservation $reservation): RedirectResponse
    {
        if (!$reservation->checkOut()) {
            return back()->with('error', 'Reservation cannot be checked out.');
        }

        return back()->with('success', 'Guest checked out successfully.');
    }

    /**
     * Cancel a reservation.
     */
    public function cancel(Reservation $reservation): RedirectResponse
    {
        if ($reservation->status === Reservation::STATUS_CANCELLED) {
            return back()->with('error', 'Reservation is already cancelled.');
        }

        if ($reservation->status === Reservation::STATUS_CHECKED_OUT) {
            return back()->with('error', 'Cannot cancel a completed reservation.');
        }

        DB::transaction(function () use ($reservation) {
            $reservation->update(['status' => Reservation::STATUS_CANCELLED]);
            if ($reservation->room->status === Room::STATUS_RESERVED) {
                $reservation->room->update(['status' => Room::STATUS_AVAILABLE]);
            }
        });

        return back()->with('success', 'Reservation cancelled successfully.');
    }
}
