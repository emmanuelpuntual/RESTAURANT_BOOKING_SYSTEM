<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservation extends Model
{
    protected $fillable = [
        'customer_id',
        'reservation_status_id',
        'time_slot_id',
        'reservation_date',
        'number_of_guests',
        'special_request'
    ];

    protected $casts = [
        'reservation_date' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(ReservationStatus::class, 'reservation_status_id');
    }

    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function tables(): HasMany
    {
        return $this->hasMany(ReservationTable::class);
    }

    public function payment(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}