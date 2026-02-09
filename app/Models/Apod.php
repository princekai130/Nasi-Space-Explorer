<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apod extends Model
{
    protected $fillable = [
        'date',
        'title',
        'image_url', 
        'media_type',
        'explanation',
        'published',
    ];

}

