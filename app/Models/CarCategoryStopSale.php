<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarCategoryStopSale extends Model
{
    protected $fillable = [
        'car_category_id',
        'stop_sales_from',
        'stop_sales_to',
    ];

     public function category()
    {
        return $this->belongsTo(CarCategory::class, 'car_category_id');
    }

}