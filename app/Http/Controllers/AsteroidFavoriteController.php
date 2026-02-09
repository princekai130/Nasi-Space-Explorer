<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AsteroidFavoriteController extends Controller
{
    public function index()
    {
        $path = 'json/asteroid_favorites.json';

        $favorites = [];

        if (Storage::disk('private')->exists($path)) {
            $favorites = json_decode(
                Storage::disk('private')->get($path),
                true
            );
        }

        return view('asteroids.favorites', compact('favorites'));
    }

    public function store(Request $request)
    {
        $path = 'json/asteroid_favorites.json';

        $favorites = [];

        if (Storage::disk('private')->exists($path)) {
            $favorites = json_decode(
                Storage::disk('private')->get($path),
                true
            );
        }

        $favorites[] = [
            'id'            => uniqid(), 
            'name'          => $request->name,
            'diameter'      => $request->diameter,
            'miss_distance' => $request->miss_distance,
            'hazardous'     => (bool) $request->hazardous,
            'saved_at'      => now()->toDateTimeString(),
        ];

        Storage::disk('private')->put(
            $path,
            json_encode($favorites, JSON_PRETTY_PRINT)
        );

        return back()->with('success', 'Asteroid berhasil diarsipkan');
    }

    public function destroy($id)
    {
        $path = 'json/asteroid_favorites.json';

        if (!Storage::disk('private')->exists($path)) {
            return back();
        }

        $favorites = json_decode(
            Storage::disk('private')->get($path),
            true
        );

        // hapus berdasarkan id
        $favorites = array_values(array_filter($favorites, function ($item) use ($id) {
            return $item['id'] !== $id;
        }));

        Storage::disk('private')->put(
            $path,
            json_encode($favorites, JSON_PRETTY_PRINT)
        );

        return back()->with('success', 'Asteroid berhasil dihapus');
    }
}
