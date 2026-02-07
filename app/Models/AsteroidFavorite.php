<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsteroidFavorite extends Model
{
    protected $fillable = [
    'user_id',
    'name',
    'diameter',
    'miss_distance',
    'hazardous'
    ];

}
