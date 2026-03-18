<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $guarded = [];
    
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'discount_code', 'code');
    }

}
