<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seasons extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['title_el', 'title_en'];

    public function ranges()
    {
        return $this->hasMany(SeasonRange::class,'season_id');
    }

    public function carSeasons()
    {
        return $this->hasMany(Car_Season::class, 'season_id');
    }

    public function cars()
    {
        return $this->belongsToMany(Car::class, 'cars_seasons')
                    ->withPivot('days', 'price')
                    ->withTimestamps();
    }
}
