<?php

namespace App\Http\Controllers;

use App\Models\Apod;
use App\Models\Asteroid;
use App\Models\Planet;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'apodCount'       => Apod::count(),
            'asteroidCount'   => Asteroid::count(),
            'planetCount'     => Planet::where('published', true)->count(),
            'favoriteCount'   => Favorite::where('user_id', Auth::id())->count(),
            'lastActivities'  => Favorite::where('user_id', Auth::id())
                                    ->latest()
                                    ->take(5)
                                    ->get(),
        ]);
    }
}
