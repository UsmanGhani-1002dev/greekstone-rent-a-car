<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CmsInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'key', 'title_el', 'title_en', 'subtitle_el', 'subtitle_en', 'text_el', 'text_en', 
        'title_it', 'subtitle_it', 'text_it','icon','background','picture', 'meta', 'position', 'status'
    ];
}
