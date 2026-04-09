<?php

namespace App\Http\Controllers;

use App\Models\TimeSlot;
use App\Models\RestaurantTable;
use App\Models\ReservationStatus;
use App\Models\Customer;
use App\Models\Reservation;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $timeSlots = TimeSlot::orderBy('start_time')->get()->map(function ($slot) {
            return [
                'id' => $slot->id,
                'start_time' => $slot->start_time instanceof \Carbon\Carbon ? $slot->start_time->format('H:i:s') : $slot->start_time,
                'end_time' => $slot->end_time instanceof \Carbon\Carbon ? $slot->end_time->format('H:i:s') : $slot->end_time,
            ];
        });
        return view('booking.index', compact('timeSlots'));
    }

    public function getAvailableTables(Request $request)
    {
        $date = $request->input('date');
        $timeSlotId = $request->input('time_slot_id');
        $guests = $request->input('guests', 2);

        $bookedTableIds = Reservation::where('reservation_date', $date)
            ->where('time_slot_id', $timeSlotId)
            ->with('tables')
            ->get()
            ->pluck('tables.*.table_id')
            ->flatten()
            ->unique();

        $tables = RestaurantTable::where('status', 'available')
            ->where('capacity', '>=', $guests)
            ->whereNotIn('id', $bookedTableIds)
            ->get();

        return response()->json($tables);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'date' => 'required|date|after_or_equal:today',
            'time_slot_id' => 'required|exists:time_slots,id',
            'guests' => 'required|integer|min:1|max:20',
            'table_id' => 'required|exists:restaurant_tables,id',
            'special_requests' => 'nullable|string',
        ]);

        $customer = Customer::firstOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'phone' => $validated['phone']
            ]
        );

        $statusPending = ReservationStatus::where('status_name', 'pending')->first();

        $reservation = Reservation::create([
            'customer_id' => $customer->id,
            'reservation_status_id' => $statusPending->id,
            'time_slot_id' => $validated['time_slot_id'],
            'reservation_date' => $validated['date'],
            'number_of_guests' => $validated['guests'],
            'special_request' => $validated['special_requests'] ?? null,
        ]);

        $reservation->tables()->create([
            'table_id' => $validated['table_id']
        ]);

        return redirect()->route('booking.confirmation', $reservation->id)
            ->with('success', 'Reservation created successfully!');
    }

    public function confirmation($id)
    {
        $reservation = Reservation::with(['customer', 'timeSlot', 'tables.restaurantTable', 'status'])
            ->findOrFail($id);
        return view('booking.confirmation', compact('reservation'));
    }

    public function myBookings(Request $request)
    {
        $email = $request->input('email');
        $reservations = collect();

        if ($email) {
            $customer = Customer::where('email', $email)->first();
            if ($customer) {
                $reservations = Reservation::with(['timeSlot', 'tables.restaurantTable', 'status'])
                    ->where('customer_id', $customer->id)
                    ->orderBy('reservation_date', 'desc')
                    ->get();
            }
        }

        return view('booking.my-bookings', compact('reservations', 'email'));
    }
}