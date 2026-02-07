<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class AsteroidController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');

        $response = Http::get('https://api.nasa.gov/neo/rest/v1/feed', [
            'start_date' => $today,
            'end_date'   => $today,
            'api_key'    => env('NASA_API_KEY', 'DEMO_KEY'),
        ]);

        if (!$response->successful()) {
            abort(500, 'NASA NEO API error');
        }

        $data = $response->json();

        // safety check
        if (!isset($data['near_earth_objects'])) {
            abort(500, 'Invalid NASA NEO response');
        }

        // ambil asteroid hari ini (safe)
        $asteroids = $data['near_earth_objects'][$today] ?? [];

        return view('asteroids.index', compact('asteroids'));
    }

}
