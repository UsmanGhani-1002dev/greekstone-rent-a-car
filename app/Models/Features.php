<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Features extends Model
{
    use HasFactory;
    
    protected $casts = [
        'charge_per_day' => 'boolean',
    ];


    protected $fillable = [
        'title_el',
        'summary_el',
        'title_en',
        'summary_en',
        'title_it',
        'summary_it',
        'price',
        'charge_per_day',
        'icon',
        'situation'
    ];

    public function cars()
    {
        return $this->belongsToMany(Car::class, 'car_feature', 'feature_id', 'car_id');
    }


}
