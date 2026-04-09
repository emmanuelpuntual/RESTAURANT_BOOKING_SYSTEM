<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect()->route('booking.index');
});

Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/confirmation/{id}', [BookingController::class, 'confirmation'])->name('booking.confirmation');
Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.my-bookings');
Route::get('/available-tables', [BookingController::class, 'getAvailableTables'])->name('booking.available-tables');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/reservations', [AdminController::class, 'reservations'])->name('reservations');
    Route::put('/reservations/{id}/status', [AdminController::class, 'updateStatus'])->name('reservations.update-status');
    Route::delete('/reservations/{id}', [AdminController::class, 'destroyReservation'])->name('reservations.destroy');
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::get('/tables', [AdminController::class, 'tables'])->name('tables');
    Route::put('/tables/{id}', [AdminController::class, 'updateTable'])->name('tables.update');
    Route::get('/time-slots', [AdminController::class, 'timeSlots'])->name('time-slots');
    Route::post('/time-slots', [AdminController::class, 'storeTimeSlot'])->name('time-slots.store');
    Route::delete('/time-slots/{id}', [AdminController::class, 'destroyTimeSlot'])->name('time-slots.destroy');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::get('/payments/{reservationId}/create', [AdminController::class, 'createPayment'])->name('payments.create');
    Route::post('/payments/{reservationId}', [AdminController::class, 'storePayment'])->name('payments.store');
});