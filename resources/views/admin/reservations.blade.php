@extends('layouts.app')

@section('title', 'Reservations')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">All Reservations</h2>
    
    <div class="card">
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
                            <th>Created</th>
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
                            <td>{{ $reservation->created_at->format('M j, Y') }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#statusModal{{ $reservation->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.reservations.destroy', $reservation->id) }}" class="d-inline" onsubmit="return confirm('Delete this reservation?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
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