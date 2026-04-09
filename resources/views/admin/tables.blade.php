@extends('layouts.app')

@section('title', 'Tables')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Restaurant Tables</h2>
    
    <div class="row">
        @foreach($tables as $table)
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h4>Table {{ $table->table_number }}</h4>
                    <p class="text-muted mb-1">Capacity: {{ $table->capacity }} guests</p>
                    @if($table->location)
                        <p class="text-muted mb-3">{{ $table->location }}</p>
                    @endif
                    @php
                        $statusClass = match($table->status) {
                            'available' => 'status-available',
                            'occupied' => 'status-occupied',
                            default => 'status-maintenance'
                        };
                    @endphp
                    <span class="table-status {{ $statusClass }} mb-3 d-inline-block">{{ $table->status }}</span>
                    
                    <form method="POST" action="{{ route('admin.tables.update', $table->id) }}" class="mt-2">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="available" {{ $table->status == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="occupied" {{ $table->status == 'occupied' ? 'selected' : '' }}>Occupied</option>
                            <option value="maintenance" {{ $table->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection