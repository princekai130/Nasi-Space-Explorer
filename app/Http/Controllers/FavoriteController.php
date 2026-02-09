<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FavoriteController extends Controller
{
    public function index()
    {
        $path = 'json/apod_favorites.json';

        $favorites = [];

        if (Storage::disk('private')->exists($path)) {
            $favorites = json_decode(
                Storage::disk('private')->get($path),
                true
            );
        }

        return view('favorites.index', [
            'favorites' => $favorites
        ]);
    }

    public function store(Request $request)
    {
        Favorite::create([
            'user_id'     => Auth::user()->id,
            'title'       => $request->title,
            'image_url'   => $request->image_url,
            'explanation' => $request->explanation,
            'date'        => $request->date,
            'media_type'  => $request->media_type,
        ]);

        return back()->with('success', 'Objek berhasil diarsipkan');
    }

    public function destroy($index)
    {
        $path = 'json/apod_favorites.json';

        if (!Storage::disk('private')->exists($path)) {
            return back()->with('error', 'File tidak ditemukan');
        }

        $favorites = json_decode(
            Storage::disk('private')->get($path),
            true
        );

        // 🔥 hapus berdasarkan index
        if (isset($favorites[$index])) {
            unset($favorites[$index]);

            // reset index array
            $favorites = array_values($favorites);

            Storage::disk('private')->put(
                $path,
                json_encode($favorites, JSON_PRETTY_PRINT)
            );
        }

        return back()->with('success', 'Arsip APOD berhasil dihapus');
    }
}