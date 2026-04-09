@extends('layouts.app')

@section('title', 'Record Payment')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Record Payment</h2>
    
    <div class="card">
        <div class="card-body">
            <div class="mb-4 p-3 bg-light rounded">
                <h5>Reservation Details</h5>
                <p class="mb-1"><strong>Customer:</strong> {{ $reservation->customer->name }}</p>
                <p class="mb-1"><strong>Date:</strong> {{ $reservation->reservation_date->format('F j, Y') }}</p>
                <p class="mb-0"><strong>Guests:</strong> {{ $reservation->number_of_guests }}</p>
            </div>

            <form method="POST" action="{{ route('admin.payments.store', $reservation->id) }}">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Transaction Reference (Optional)</label>
                        <input type="text" name="transaction_reference" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method_id" class="form-select" required>
                            @foreach($methods as $method)
                                <option value="{{ $method->id }}">{{ $method->method_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="payment_status_id" class="form-select" required>
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->status_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Record Payment</button>
                <a href="{{ route('admin.payments') }}" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection