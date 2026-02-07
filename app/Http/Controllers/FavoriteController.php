<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::where('user_id', Auth::id())->get();
        return view('favorites.index', compact('favorites'));
    }

    public function store(Request $request)
    {
        Favorite::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'image_url' => $request->image_url,
            'explanation' => $request->explanation
        ]);

        return back()->with('success','Saved to favorites!');
    }

    public function destroy($id)
    {
        Favorite::findOrFail($id)->delete();
        return back()->with('success','Deleted!');
    }
}
