<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Staff extends Authenticatable
{
    protected $table = 'staff';
    protected $fillable = ['name', 'email', 'role', 'password'];
    protected $hidden = ['password'];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}