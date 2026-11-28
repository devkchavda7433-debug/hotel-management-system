<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class GuestController extends Controller
{
    /**
     * Display a listing of guests.
     */
    public function index(Request $request): View
    {
        $query = Guest::with('user');

        // Search by name, email, phone, or document number
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('document_number', 'like', "%{$search}%");
            });
        }

        // Filter by document type
        if ($docType = $request->input('document_type')) {
            $query->where('document_type', $docType);
        }

        $guests = $query->orderBy('name')->paginate(20);

        return view('hotel.guests.index', compact('guests'));
    }

    /**
     * Show the form for creating a new guest.
     */
    public function create(): View
    {
        return view('hotel.guests.create');
    }

    /**
     * Store a newly created guest in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:guests,email',
            'phone' => 'nullable|string|max:20',
            'document_type' => 'nullable|in:passport,national_id,driver_license,other',
            'document_number' => 'nullable|string|max:50|unique:guests,document_number',
            'nationality' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        Guest::create($validated);

        return redirect()->route('hotel.guests.index')
            ->with('success', 'Guest created successfully.');
    }

    /**
     * Display the specified guest.
     */
    public function show(Guest $guest): View
    {
        $guest->load(['reservations' => function ($query) {
            $query->orderBy('check_in', 'desc');
        }]);

        return view('hotel.guests.show', compact('guest'));
    }

    /**
     * Show the form for editing the specified guest.
     */
    public function edit(Guest $guest): View
    {
        return view('hotel.guests.edit', compact('guest'));
    }

    /**
     * Update the specified guest in storage.
     */
    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:guests,email,' . $guest->id,
            'phone' => 'nullable|string|max:20',
            'document_type' => 'nullable|in:passport,national_id,driver_license,other',
            'document_number' => 'nullable|string|max:50|unique:guests,document_number,' . $guest->id,
            'nationality' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $guest->update($validated);

        return redirect()->route('hotel.guests.show', $guest)
            ->with('success', 'Guest updated successfully.');
    }
}
