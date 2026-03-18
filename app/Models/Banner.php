<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_el',
        'title_en',
        'subtitle_en',
        'subtitle_el',
        'subtitle_it',
        'summary_el',
        'summary_en',
        'title_it',
        'summary_it',
        'pictures',
        'status',
        'position',
    ];

    public function upload()
    {
        return $this->hasOne(CmsUploads::class, 'foreign_id');
    }


}
