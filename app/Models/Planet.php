<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Planet extends Model
{
    protected $fillable = [
        'name',
        'english_name',
        'type',
        'gravity',
        'radius',
        'density',
        'moons',
        'image_url',
        'published',
        'source',
    ];

    protected $appends = ['image_url'];
}

