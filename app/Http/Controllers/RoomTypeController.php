<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class RoomTypeController extends Controller
{
    /**
     * Display a listing of room types.
     */
    public function index(): View
    {
        $roomTypes = RoomType::orderBy('sort_order')->orderBy('name')->paginate(20);
        return view('hotel.room-types.index', compact('roomTypes'));
    }

    /**
     * Show the form for creating a new room type.
     */
    public function create(): View
    {
        return view('hotel.room-types.create');
    }

    /**
     * Store a newly created room type in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:room_types,name',
            'description' => 'nullable|string|max:500',
            'capacity' => 'required|integer|min:1|max:20',
            'base_price' => 'required|numeric|min:0|max:999999',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:100',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        RoomType::create($validated);

        return redirect()->route('hotel.room-types.index')
            ->with('success', 'Room type created successfully.');
    }

    /**
     * Show the form for editing the specified room type.
     */
    public function edit(RoomType $roomType): View
    {
        return view('hotel.room-types.edit', compact('roomType'));
    }

    /**
     * Update the specified room type in storage.
     */
    public function update(Request $request, RoomType $roomType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:room_types,name,' . $roomType->id,
            'description' => 'nullable|string|max:500',
            'capacity' => 'required|integer|min:1|max:20',
            'base_price' => 'required|numeric|min:0|max:999999',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:100',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        $roomType->update($validated);

        return redirect()->route('hotel.room-types.index')
            ->with('success', 'Room type updated successfully.');
    }

    /**
     * Remove the specified room type from storage.
     */
    public function destroy(RoomType $roomType): RedirectResponse
    {
        // Prevent deletion if room type has rooms
        if ($roomType->rooms()->exists()) {
            return redirect()->route('hotel.room-types.index')
                ->with('error', 'Cannot delete room type that has rooms assigned.');
        }

        $roomType->delete();

        return redirect()->route('hotel.room-types.index')
            ->with('success', 'Room type deleted successfully.');
    }
}
