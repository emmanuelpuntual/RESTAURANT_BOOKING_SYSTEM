<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $fillable = ['start_time', 'end_time'];
    public $timestamps = false;

    protected $casts = [
        'start_time' => 'datetime:H:i:s',
        'end_time' => 'datetime:H:i:s',
    ];

    public function getStartTimeFormattedAttribute()
    {
        return $this->start_time instanceof \Carbon\Carbon 
            ? $this->start_time->format('g:i A') 
            : \Carbon\Carbon::createFromFormat('H:i:s', $this->start_time)->format('g:i A');
    }

    public function getEndTimeFormattedAttribute()
    {
        return $this->end_time instanceof \Carbon\Carbon 
            ? $this->end_time->format('g:i A') 
            : \Carbon\Carbon::createFromFormat('H:i:s', $this->end_time)->format('g:i A');
    }
}