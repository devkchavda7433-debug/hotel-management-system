<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public Direct Online Booking Routes
Route::get('/book', [\App\Http\Controllers\BookingController::class, 'create'])->name('booking.create');
Route::post('/book', [\App\Http\Controllers\BookingController::class, 'store'])->name('booking.store');
Route::get('/book/confirmation/{reservation}', [\App\Http\Controllers\BookingController::class, 'confirmation'])->name('booking.confirmation');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Hotel Management Routes (Staff and Admin only)
Route::prefix('hotel')->name('hotel.')->middleware(['auth', 'verified', 'admin-staff'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('hotel.dashboard');
    })->name('dashboard');

    // Rooms
    Route::get('/rooms', [\App\Http\Controllers\RoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/create', [\App\Http\Controllers\RoomController::class, 'create'])->name('rooms.create');
    Route::post('/rooms', [\App\Http\Controllers\RoomController::class, 'store'])->name('rooms.store');
    Route::get('/rooms/{room}', [\App\Http\Controllers\RoomController::class, 'show'])->name('rooms.show');
    Route::get('/rooms/{room}/edit', [\App\Http\Controllers\RoomController::class, 'edit'])->name('rooms.edit');
    Route::patch('/rooms/{room}', [\App\Http\Controllers\RoomController::class, 'update'])->name('rooms.update');
    Route::delete('/rooms/{room}', [\App\Http\Controllers\RoomController::class, 'destroy'])->name('rooms.destroy');

    // Reservations
    Route::get('/reservations', [\App\Http\Controllers\ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create', [\App\Http\Controllers\ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [\App\Http\Controllers\ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{reservation}', [\App\Http\Controllers\ReservationController::class, 'show'])->name('reservations.show');
    Route::patch('/reservations/{reservation}/check-in', [\App\Http\Controllers\ReservationController::class, 'checkIn'])->name('reservations.check-in');
    Route::patch('/reservations/{reservation}/check-out', [\App\Http\Controllers\ReservationController::class, 'checkOut'])->name('reservations.check-out');
    Route::patch('/reservations/{reservation}/cancel', [\App\Http\Controllers\ReservationController::class, 'cancel'])->name('reservations.cancel');

    // Guests
    Route::get('/guests', [\App\Http\Controllers\GuestController::class, 'index'])->name('guests.index');
    Route::get('/guests/create', [\App\Http\Controllers\GuestController::class, 'create'])->name('guests.create');
    Route::post('/guests', [\App\Http\Controllers\GuestController::class, 'store'])->name('guests.store');
    Route::get('/guests/{guest}', [\App\Http\Controllers\GuestController::class, 'show'])->name('guests.show');
    Route::get('/guests/{guest}/edit', [\App\Http\Controllers\GuestController::class, 'edit'])->name('guests.edit');
    Route::patch('/guests/{guest}', [\App\Http\Controllers\GuestController::class, 'update'])->name('guests.update');

    // Room Types
    Route::get('/room-types', [\App\Http\Controllers\RoomTypeController::class, 'index'])->name('room-types.index');
    Route::get('/room-types/create', [\App\Http\Controllers\RoomTypeController::class, 'create'])->name('room-types.create');
    Route::post('/room-types', [\App\Http\Controllers\RoomTypeController::class, 'store'])->name('room-types.store');
    Route::get('/room-types/{roomType}/edit', [\App\Http\Controllers\RoomTypeController::class, 'edit'])->name('room-types.edit');
    Route::patch('/room-types/{roomType}', [\App\Http\Controllers\RoomTypeController::class, 'update'])->name('room-types.update');
    Route::delete('/room-types/{roomType}', [\App\Http\Controllers\RoomTypeController::class, 'destroy'])->name('room-types.destroy');

    // Payments
    Route::post('/reservations/{reservation}/payments', [\App\Http\Controllers\PaymentController::class, 'store'])->name('payments.store');

    // Reports
    Route::get('/reports/occupancy', [\App\Http\Controllers\ReportController::class, 'occupancy'])->name('reports.occupancy');
    Route::get('/reports/revenue', [\App\Http\Controllers\ReportController::class, 'revenue'])->name('reports.revenue');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
