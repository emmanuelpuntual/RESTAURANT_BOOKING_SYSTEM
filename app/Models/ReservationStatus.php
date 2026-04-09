<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservationStatus extends Model
{
    protected $table = 'reservation_statuses';
    protected $fillable = ['status_name'];
    public $timestamps = false;
}