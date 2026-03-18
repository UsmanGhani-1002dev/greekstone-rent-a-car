<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'surname', 'address','sender_email', 'phone', 'fax', 'town', 'zip', 'country', 'phone', 'fax', 'message', 'created_ip'
    ];
}
