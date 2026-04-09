@extends('layouts.app')

@section('title', 'Reservation Confirmed')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="mb-3">Reservation Confirmed!</h2>
                    <p class="text-muted mb-4">Your table has been successfully reserved.</p>
                    
                    <div class="text-start bg-light p-4 rounded">
                        <h5 class="border-bottom pb-2 mb-3">Reservation Details</h5>
                        <p class="mb-2"><strong>Reservation ID:</strong> #{{ $reservation->id }}</p>
                        <p class="mb-2"><strong>Name:</strong> {{ $reservation->customer->name }}</p>
                        <p class="mb-2"><strong>Email:</strong> {{ $reservation->customer->email }}</p>
                        <p class="mb-2"><strong>Phone:</strong> {{ $reservation->customer->phone }}</p>
                        <p class="mb-2"><strong>Date:</strong> {{ $reservation->reservation_date->format('F j, Y') }}</p>
                        <p class="mb-2"><strong>Time:</strong> {{ $reservation->timeSlot->start_time_formatted }} - {{ $reservation->timeSlot->end_time_formatted }}</p>
                        <p class="mb-2"><strong>Guests:</strong> {{ $reservation->number_of_guests }}</p>
                        <p class="mb-2"><strong>Table:</strong> Table {{ $reservation->tables->first()->restaurantTable->table_number ?? 'N/A' }}</p>
                        <p class="mb-2"><strong>Status:</strong> <span class="table-status status-pending">{{ $reservation->status->status_name }}</span></p>
                        @if($reservation->special_request)
                            <p class="mb-0"><strong>Special Requests:</strong> {{ $reservation->special_request }}</p>
                        @endif
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('booking.index') }}" class="btn btn-primary">Make Another Reservation</a>
                        <a href="{{ route('booking.my-bookings') }}?email={{ $reservation->customer->email }}" class="btn btn-outline-secondary">View My Bookings</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection