@extends('layouts.app')

@section('title', 'Book a Table')

@section('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        padding: 60px 0;
        margin-bottom: 40px;
    }
    .booking-card {
        max-width: 600px;
        margin: 0 auto;
    }
</style>
@endsection

@section('content')
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4">Book Your Table</h1>
        <p class="lead">Reserve your perfect dining experience</p>
    </div>
</div>

<div class="container">
    <div class="card booking-card">
        <div class="card-body p-4">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form id="bookingForm" method="POST" action="{{ route('booking.store') }}" onsubmit="this.querySelector('#submitBtn').disabled = true;">
                @csrf
                
                <h5 class="mb-3"><i class="bi bi-person-fill"></i> Your Information</h5>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="tel" name="phone" class="form-control" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>

                <h5 class="mb-3"><i class="bi bi-calendar-event"></i> Reservation Details</h5>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" id="date" class="form-control" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Number of Guests</label>
                        <select name="guests" id="guests" class="form-select" required>
                            @for($i = 1; $i <= 20; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'Guest' : 'Guests' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Time Slot</label>
                        <select name="time_slot_id" id="timeSlot" class="form-select" required>
                            <option value="">Select a date first</option>
                        </select>
                    </div>
                </div>

                <div id="tablesSection" style="display: none;">
                    <h5 class="mb-3"><i class="bi bi-grid"></i> Available Tables</h5>
                    <div class="row mb-4" id="tablesContainer">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Special Requests (Optional)</label>
                    <textarea name="special_requests" class="form-control" rows="3" placeholder="Any dietary requirements or special occasions?"></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100" id="submitBtn" disabled>
                    <i class="bi bi-check-circle"></i> Confirm Reservation
                </button>
            </form>
        </div>
    </div>
</div>

<script>
const dateInput = document.getElementById('date');
const guestsInput = document.getElementById('guests');
const timeSlotSelect = document.getElementById('timeSlot');
const tablesSection = document.getElementById('tablesSection');
const tablesContainer = document.getElementById('tablesContainer');
const submitBtn = document.getElementById('submitBtn');

const timeSlots = @json($timeSlots);

function updateTimeSlots() {
    const date = dateInput.value;
    if (!date) return;
    
    timeSlotSelect.innerHTML = '<option value="">Select a time</option>';
    timeSlots.forEach(slot => {
        const option = document.createElement('option');
        option.value = slot.id;
        const start = slot.start_time.includes(':') && slot.start_time.length > 5 
            ? slot.start_time.substring(0, 5) 
            : slot.start_time;
        const end = slot.end_time.includes(':') && slot.end_time.length > 5 
            ? slot.end_time.substring(0, 5) 
            : slot.end_time;
        option.textContent = start + ' - ' + end;
        timeSlotSelect.appendChild(option);
    });
}

async function updateTables() {
    const date = dateInput.value;
    const timeSlotId = timeSlotSelect.value;
    const guests = guestsInput.value;
    
    if (!date || !timeSlotId) {
        tablesSection.style.display = 'none';
        submitBtn.disabled = true;
        return;
    }

    try {
        const response = await fetch('/available-tables?date=' + date + '&time_slot_id=' + timeSlotId + '&guests=' + guests);
        const tables = await response.json();
        
        tablesContainer.innerHTML = '';
        if (tables.length === 0) {
            tablesContainer.innerHTML = '<div class="col-12"><div class="alert alert-warning">No tables available for this time slot.</div></div>';
            submitBtn.disabled = true;
        } else {
            tables.forEach(table => {
                const col = document.createElement('div');
                col.className = 'col-md-6 mb-3';
                col.innerHTML = '<div class="card"><div class="card-body"><div class="form-check"><input class="form-check-input" type="radio" name="table_id" value="' + table.id + '" required><label class="form-check-label w-100"><strong>Table ' + table.table_number + '</strong><br><small class="text-muted"><i class="bi bi-people"></i> Capacity: ' + table.capacity + (table.location ? ' | ' + table.location : '') + '</small></label></div></div></div>';
                tablesContainer.appendChild(col);
            });
            submitBtn.disabled = false;
        }
        tablesSection.style.display = 'block';
    } catch (error) {
        console.error('Error loading tables:', error);
    }
}

dateInput.addEventListener('change', function() {
    updateTimeSlots();
    updateTables();
});

guestsInput.addEventListener('change', updateTables);
timeSlotSelect.addEventListener('change', updateTables);
</script>
@endsection