<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boss extends Model
{
    protected $fillable = [
        'name',
        'rank',
        'level',
        'location',
        'region',
        'profession',
        'element',
        'has_minions',
    ];
}
