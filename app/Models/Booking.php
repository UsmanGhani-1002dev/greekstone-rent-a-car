<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Booking extends Model
{
    use HasFactory;

    protected $guarded = [];
    

    public function features()
    {
        return $this->hasMany(BookingFeatures::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }
    
     public function payment()
    {
        return $this->hasOne(Payment::class); // assuming 1 booking = 1 payment
    }
    
    public function pickupLocation()
    {
        return $this->belongsTo(Location::class, 'location_pickup');
    }

    public function returnLocation()
    {
        return $this->belongsTo(Location::class, 'location_return');
    }
}
