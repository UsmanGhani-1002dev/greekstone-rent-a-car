<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_el',
        'title',
        'title_it',
        'summary_title',
        'positions',
        'doors',
        'air_conditioning',
        'car_category_id',
        'type',
        'motor',
        'extras',
        'pictures',
        'situation',
        'offering',
        'hot_deal'
    ];

    public function category()
    {
        return $this->belongsTo(CarCategory::class,'car_category_id');
    }

    public function features()
    {
        return $this->belongsToMany(Features::class, 'car_feature', 'car_id', 'feature_id');
    }
    
    public function similarCars()
    {
        return $this->belongsToMany(Car::class, 'cars_cars', 'car_id', 'similar_car_id');
    }

    public function seasons()
    {
        return $this->belongsToMany(Seasons::class, 'cars_seasons', 'car_id', 'season_id')
                    ->withPivot('days', 'price')
                    ->withTimestamps();
    }

    public function car_seasons()
    {
        return $this->hasMany(Car_Season::class);
    }

}


