@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Payments</h2>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Reservation</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr>
                            <td>#{{ $payment->id }}</td>
                            <td>#{{ $payment->reservation_id }}</td>
                            <td>{{ $payment->reservation->customer->name }}</td>
                            <td>${{ number_format($payment->amount, 2) }}</td>
                            <td>{{ $payment->paymentMethod->method_name }}</td>
                            <td>
                                @php
                                    $statusClass = match($payment->paymentStatus->status_name) {
                                        'completed' => 'status-confirmed',
                                        'failed' => 'status-cancelled',
                                        default => 'status-pending'
                                    };
                                @endphp
                                <span class="table-status {{ $statusClass }}">{{ $payment->paymentStatus->status_name }}</span>
                            </td>
                            <td>{{ $payment->payment_date ? $payment->payment_date->format('M j, Y') : 'N/A' }}</td>
                            <td>
                                <a href="{{ route('admin.payments.create', $payment->reservation_id) }}" class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection