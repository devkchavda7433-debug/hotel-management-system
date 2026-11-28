<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display hotel occupancy report.
     */
    public function occupancy(Request $request): View
    {
        $totalRooms = Room::where('is_active', true)->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $reservedRooms = Room::where('status', 'reserved')->count();
        $availableRooms = Room::where('status', 'available')->where('is_active', true)->count();
        $maintenanceRooms = Room::where('status', 'maintenance')->count();
        $cleaningRooms = Room::where('status', 'cleaning')->count();

        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0;

        $rooms = Room::with('type')->orderBy('floor')->orderBy('number')->get();

        return view('hotel.reports.occupancy', compact(
            'totalRooms',
            'occupiedRooms',
            'reservedRooms',
            'availableRooms',
            'maintenanceRooms',
            'cleaningRooms',
            'occupancyRate',
            'rooms'
        ));
    }

    /**
     * Display revenue report.
     */
    public function revenue(Request $request): View|\Illuminate\Http\RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('hotel.dashboard')->with('error', 'Unauthorized. Only hotel administrators can access revenue reports.');
        }

        $todayRevenue = Payment::whereDate('created_at', today())->where('status', 'completed')->sum('amount');
        $thisMonthRevenue = Payment::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'completed')
            ->sum('amount');
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');

        $recentPayments = Payment::with('reservation.guest')
            ->latest()
            ->paginate(15);

        return view('hotel.reports.revenue', compact(
            'todayRevenue',
            'thisMonthRevenue',
            'totalRevenue',
            'recentPayments'
        ));
    }
}
