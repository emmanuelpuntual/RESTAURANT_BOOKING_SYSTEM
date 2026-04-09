<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantHour extends Model
{
    protected $table = 'restaurant_hours';
    protected $fillable = ['day_of_week', 'opening_time', 'closing_time'];
}