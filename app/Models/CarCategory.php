<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'credit_card_discount',
        'cash_discount',
        'stop_sales_from',
        'stop_sales_up_to'
    ];

    public function cars()
    {
        return $this->hasMany(Car::class);
    }
    
    public function stopSales()
    {
        return $this->hasMany(CarCategoryStopSale::class);
    }
}
