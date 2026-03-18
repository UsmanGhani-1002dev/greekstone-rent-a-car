<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingFeatures extends Model
{
    use HasFactory;

    // Define the table name
    protected $table = 'bookings_features';

    // Define the fillable attributes (fields you want to mass assign)
    protected $fillable = [
        'booking_id',
        'feature_id',
        'price',
        'charge_daily',
    ];

    // Define the relationship with the Booking model
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Define the relationship with the Feature model
    public function feature()
    {
        return $this->belongsTo(related: Features::class);
    }
}

