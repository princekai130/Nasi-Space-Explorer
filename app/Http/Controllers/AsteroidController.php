<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Asteroid;

class AsteroidController extends Controller
{
    public function index()
    {
        $asteroids = Asteroid::orderBy('approach_date', 'desc')->get();

        return view('asteroids.index', compact('asteroids'));
    }
}
