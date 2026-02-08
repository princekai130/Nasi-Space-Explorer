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
            'user_id'     => auth()->id(),
            'title'       => $request->title,
            'image_url'   => $request->image_url,
            'explanation' => $request->explanation,
            'date'        => $request->date,
            'media_type'  => $request->media_type,
        ]);

        return back()->with('success', 'Objek berhasil diarsipkan');
    }

    public function destroy($id)
    {
        Favorite::findOrFail($id)->delete();
        return back()->with('success','Deleted!');
    }
}
