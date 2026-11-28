<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RoomController extends Controller
{
    /**
     * Display a listing of rooms.
     */
    public function index(Request $request): View
    {
        $query = Room::with('type');

        // Filter by status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by room type if provided
        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }

        // Filter by availability
        if ($request->boolean('available')) {
            $query->where('status', 'available')->where('is_active', true);
        }

        $rooms = $query->orderBy('floor')->orderBy('number')->paginate(20);
        $roomTypes = RoomType::where('is_active', true)->orderBy('name')->get();

        return view('hotel.rooms.index', compact('rooms', 'roomTypes'));
    }

    /**
     * Show the form for creating a new room.
     */
    public function create(): View
    {
        $roomTypes = RoomType::where('is_active', true)->orderBy('name')->get();
        return view('hotel.rooms.create', compact('roomTypes'));
    }

    /**
     * Store a newly created room in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'number' => 'required|string|max:10|unique:rooms,number',
            'floor' => 'nullable|integer|min:0|max:99',
            'price' => 'nullable|numeric|min:0|max:999999',
            'notes' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Room::create($validated);

        return redirect()->route('hotel.rooms.index')
            ->with('success', 'Room created successfully.');
    }

    /**
     * Display the specified room.
     */
    public function show(Room $room): View
    {
        $room->load(['type', 'reservations' => function ($query) {
            $query->orderBy('check_in', 'desc');
        }, 'housekeeping']);

        return view('hotel.rooms.show', compact('room'));
    }

    /**
     * Show the form for editing the specified room.
     */
    public function edit(Room $room): View
    {
        $roomTypes = RoomType::where('is_active', true)->orderBy('name')->get();
        return view('hotel.rooms.edit', compact('room', 'roomTypes'));
    }

    /**
     * Update the specified room in storage.
     */
    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'number' => 'required|string|max:10|unique:rooms,number,' . $room->id,
            'floor' => 'nullable|integer|min:0|max:99',
            'price' => 'nullable|numeric|min:0|max:999999',
            'notes' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $room->update($validated);

        return redirect()->route('hotel.rooms.show', $room)
            ->with('success', 'Room updated successfully.');
    }

    /**
     * Remove the specified room from storage.
     */
    public function destroy(Room $room): RedirectResponse
    {
        // Prevent deletion if room has active reservations
        if ($room->reservations()->whereIn('status', ['confirmed', 'checked_in'])->exists()) {
            return redirect()->route('hotel.rooms.show', $room)
                ->with('error', 'Cannot delete room with active reservations.');
        }

        $room->delete();

        return redirect()->route('hotel.rooms.index')
            ->with('success', 'Room deleted successfully.');
    }
}
