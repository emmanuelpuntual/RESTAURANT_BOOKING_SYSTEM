@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Admin Dashboard</h2>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ $stats['total'] }}</h3>
                    <p class="text-muted mb-0">Total Reservations</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-warning">{{ $stats['pending'] }}</h3>
                    <p class="text-muted mb-0">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success">{{ $stats['confirmed'] }}</h3>
                    <p class="text-muted mb-0">Confirmed</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-danger">{{ $stats['cancelled'] }}</h3>
                    <p class="text-muted mb-0">Cancelled</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Reservations</h5>
            <a href="{{ route('admin.reservations') }}" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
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
                            <td>
                                <strong>{{ $reservation->customer->name }}</strong><br>
                                <small class="text-muted">{{ $reservation->customer->email }}</small>
                            </td>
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
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#statusModal{{ $reservation->id }}">
                                    Update
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $reservations->links() }}
        </div>
    </div>
</div>

@foreach($reservations as $reservation)
<div class="modal fade" id="statusModal{{ $reservation->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Status - Reservation #{{ $reservation->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.reservations.update-status', $reservation->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <label class="form-label">Select Status</label>
                    <select name="status_id" class="form-select">
                        @foreach(\App\Models\ReservationStatus::all() as $status)
                            <option value="{{ $status->id }}" {{ $reservation->reservation_status_id == $status->id ? 'selected' : '' }}>
                                {{ $status->status_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection