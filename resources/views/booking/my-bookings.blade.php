@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">My Bookings</h2>
    
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('booking.my-bookings') }}" class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Enter your email to view reservations</label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" value="{{ $email ?? '' }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
        </div>
    </div>

    @if($email)
        @if($reservations->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Guests</th>
                            <th>Table</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservations as $reservation)
                        <tr>
                            <td>#{{ $reservation->id }}</td>
                            <td>{{ $reservation->reservation_date->format('M j, Y') }}</td>
                            <td>{{ $reservation->timeSlot->start_time_formatted }}</td>
                            <td>{{ $reservation->number_of_guests }}</td>
                            <td>{{ $reservation->tables->first()->restaurantTable->table_number ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $statusClass = match($reservation->status->status_name) {
                                        'confirmed' => 'status-confirmed',
                                        'cancelled' => 'status-cancelled',
                                        default => 'status-pending'
                                    };
                                @endphp
                                <span class="table-status {{ $statusClass }}">{{ $reservation->status->status_name }}</span>
                            </td>
                            <td>
                                <a href="{{ route('booking.confirmation', $reservation->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">No reservations found for this email.</div>
        @endif
    @endif
</div>
@endsection