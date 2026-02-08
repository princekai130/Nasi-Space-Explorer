<?php

namespace App\Http\Controllers;

use App\Models\Planet;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;

class PlanetController extends Controller
{
    public function userIndex()
{
    $planets = Planet::where('published', true)->get();
    return view('planets.index', compact('planets'));
}

}
