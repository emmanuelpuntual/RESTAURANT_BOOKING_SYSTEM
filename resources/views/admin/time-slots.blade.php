@extends('layouts.app')

@section('title', 'Time Slots')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Time Slots</h2>
    
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.time-slots.store') }}" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Add Time Slot</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($timeSlots as $slot)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($slot->start_time)->format('g:i A') }}</td>
                        <td>{{ \Carbon\Carbon::parse($slot->end_time)->format('g:i A') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.time-slots.destroy', $slot->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this time slot?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection