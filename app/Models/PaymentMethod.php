<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentMethod extends Model
{
    protected $table = 'payment_methods';
    protected $fillable = ['method_name'];
    public $timestamps = false;

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}