<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsMenu extends Model
{
    protected $table = 'cms_menus';

    protected $fillable = [
        'name_el',
        'name_en',
        'name_it',
        'link',
        'controller',
        'action',
        'controller_default',
        'info_key',
        'parent_id',
        'lft',
        'rght',
        'status',
    ];

}
