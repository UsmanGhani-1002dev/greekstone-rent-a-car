<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CmsUploads extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'class', 'foreign_id', 'filename', 'fullpath', 'safe', 'mimetype', 
        'filesize', 'height', 'width','position','text_el','text_en','field','status'
    ];

    public function banner()
    {
        return $this->belongsTo(Banner::class, 'foreign_id');
    }

}
