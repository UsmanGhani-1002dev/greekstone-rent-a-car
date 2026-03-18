<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CmsGroups extends Model
{
    protected $fillable = ['name', 'permit', 'default'];


    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'cms_groups_users', 'group_id', 'user_id');
    }

}
