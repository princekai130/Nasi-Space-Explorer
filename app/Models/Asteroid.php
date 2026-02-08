<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asteroid extends Model
{
    protected $fillable = [
        'neo_reference_id',
        'name',
        'diameter',
        'miss_distance',
        'velocity',
        'hazardous',
        'approach_date',
    ];

}
