<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected $table = 'cms_settings';
    
    public static function getValue($key)
    {
        return optional(self::where('key', $key)->first())->value;
    }
}
