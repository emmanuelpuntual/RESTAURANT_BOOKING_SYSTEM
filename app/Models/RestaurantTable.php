<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RestaurantTable extends Model
{
    protected $fillable = ['table_number', 'capacity', 'location', 'status'];

    public function reservationTables(): HasMany
    {
        return $this->hasMany(ReservationTable::class);
    }
}