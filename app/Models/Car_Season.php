<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car_Season extends Model
{

    use HasFactory;

    protected $table = 'cars_seasons';
    protected $fillable = [
        'car_id',
        'season_id',
        'days',
        'price',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }

    public function season()
    {
        return $this->belongsTo(Seasons::class, 'season_id');
    }
}
