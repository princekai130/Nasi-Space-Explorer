<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApodFavoriteController extends Controller
{
    private function readJson()
    {
        $path = 'json/apod_favorites.json';

        if (!Storage::exists($path)) {
            return [];
        }

        return json_decode(Storage::get($path), true) ?? [];
    }

    private function writeJson($data)
    {
        $path = 'json/apod_favorites.json';

        Storage::put(
            $path,
            json_encode($data, JSON_PRETTY_PRINT)
        );
    }

    public function store(Request $request)
    {
        $path = 'json/apod_favorites.json';

        // Ambil data lama
        $favorites = [];

        if (Storage::exists($path)) {
            $favorites = json_decode(Storage::get($path), true) ?? [];
        }

        // Data baru
        $favorites[] = [
            'id'          => uniqid(),
            'title'       => $request->title,
            'image_url'   => $request->image_url,
            'explanation' => $request->explanation,
            'date'        => $request->date,
            'media_type'  => $request->media_type,
            'saved_at'    => now()->toDateTimeString(),
        ];

        // SIMPAN ULANG
        Storage::put($path, json_encode($favorites, JSON_PRETTY_PRINT));

        return back()->with('success');
    }
}
