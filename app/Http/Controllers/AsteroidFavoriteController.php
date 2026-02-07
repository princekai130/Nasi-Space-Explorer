<?php

namespace App\Http\Controllers;

use App\Models\AsteroidFavorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsteroidFavoriteController extends Controller
{
    public function index()
    {
        $favorites = AsteroidFavorite::where('user_id', Auth::id())->get();
        return view('asteroids.favorites', compact('favorites'));
    }


    public function store(Request $request)
    {
        AsteroidFavorite::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'diameter' => $request->diameter,
            'miss_distance' => $request->miss_distance,
            'hazardous' => $request->hazardous
        ]);

        return back()->with('success','Asteroid saved!');
    }

    public function destroy($id)
    {
        AsteroidFavorite::findOrFail($id)->delete();
        return back()->with('success','Deleted!');
    }
}
