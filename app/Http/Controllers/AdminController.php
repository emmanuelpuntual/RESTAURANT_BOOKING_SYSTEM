<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Customer;
use App\Models\RestaurantTable;
use App\Models\TimeSlot;
use App\Models\ReservationStatus;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $reservations = Reservation::with(['customer', 'timeSlot', 'status', 'tables.restaurantTable'])
            ->orderBy('reservation_date', 'desc')
            ->orderBy('time_slot_id')
            ->paginate(20);

        $stats = [
            'total' => Reservation::count(),
            'pending' => Reservation::whereHas('status', function ($q) {
                $q->where('status_name', 'pending');
            })->count(),
            'confirmed' => Reservation::whereHas('status', function ($q) {
                $q->where('status_name', 'confirmed');
            })->count(),
            'cancelled' => Reservation::whereHas('status', function ($q) {
                $q->where('status_name', 'cancelled');
            })->count(),
        ];

        return view('admin.dashboard', compact('reservations', 'stats'));
    }

    public function reservations()
    {
        $reservations = Reservation::with(['customer', 'timeSlot', 'status', 'tables.restaurantTable'])
            ->orderBy('reservation_date', 'desc')
            ->paginate(50);

        return view('admin.reservations', compact('reservations'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_id' => 'required|exists:reservation_statuses,id'
        ]);

        $reservation = Reservation::findOrFail($id);
        $reservation->reservation_status_id = $request->status_id;
        $reservation->save();

        return back()->with('success', 'Status updated successfully');
    }

    public function destroyReservation($id)
    {
        Reservation::destroy($id);
        return back()->with('success', 'Reservation deleted');
    }

    public function customers()
    {
        $customers = Customer::withCount('reservations')
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return view('admin.customers', compact('customers'));
    }

    public function tables()
    {
        $tables = RestaurantTable::orderBy('table_number')->get();
        return view('admin.tables', compact('tables'));
    }

    public function updateTable(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:available,occupied,maintenance'
        ]);

        $table = RestaurantTable::findOrFail($id);
        $table->status = $request->status;
        $table->save();

        return back()->with('success', 'Table status updated');
    }

    public function timeSlots()
    {
        $timeSlots = TimeSlot::orderBy('start_time')->get();
        return view('admin.time-slots', compact('timeSlots'));
    }

    public function storeTimeSlot(Request $request)
    {
        $request->validate([
            'start_time' => 'required',
            'end_time' => 'required|after:start_time'
        ]);

        TimeSlot::create($request->all());
        return back()->with('success', 'Time slot added');
    }

    public function destroyTimeSlot($id)
    {
        TimeSlot::destroy($id);
        return back()->with('success', 'Time slot deleted');
    }

    public function payments()
    {
        $payments = Payment::with(['reservation.customer', 'paymentMethod', 'paymentStatus'])
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return view('admin.payments.index', compact('payments'));
    }

    public function createPayment(Request $request, $reservationId)
    {
        $reservation = Reservation::with('customer')->findOrFail($reservationId);
        $methods = PaymentMethod::all();
        $statuses = PaymentStatus::all();

        return view('admin.payments.create', compact('reservation', 'methods', 'statuses'));
    }

    public function storePayment(Request $request, $reservationId)
    {
        $validated = $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
            'payment_status_id' => 'required|exists:payment_statuses,id',
            'amount' => 'required|numeric|min:0',
            'transaction_reference' => 'nullable|string',
        ]);

        $validated['reservation_id'] = $reservationId;
        $validated['payment_date'] = now();

        Payment::create($validated);

        return redirect()->route('admin.reservations')->with('success', 'Payment recorded');
    }
}