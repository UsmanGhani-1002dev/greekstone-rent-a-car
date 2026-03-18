<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeasonRange extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['season_id', 'start_day', 'start_month', 'stop_day', 'stop_month'];

    public function season()
    {
        return $this->belongsTo(Seasons::class,'season_id');
    }
}
