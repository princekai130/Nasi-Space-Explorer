<?php

namespace App\Http\Controllers;

use App\Models\Asteroid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminAsteroidController extends Controller
{
    public function index()
    {
        $asteroids = Asteroid::latest()->limit(20)->get();

        return view('admin.asteroids.index', compact('asteroids'));
    }

    public function fetch(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // CEGAH LEBIH DARI 7 HARI
        if (
            \Carbon\Carbon::parse($request->start_date)
                ->diffInDays(\Carbon\Carbon::parse($request->end_date)) > 7
        ) {
            return back()->withErrors('Rentang tanggal maksimal 7 hari (aturan NASA)');
        }

        $response = Http::get(
            'https://api.nasa.gov/neo/rest/v1/feed',
            [
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date,
                'api_key'    => env('NASA_API_KEY'),
            ]
        );

        if (!$response->successful()) {
            return back()->withErrors(
                'NASA API Error: ' . $response->status()
            );
        }

        $data = $response->json()['near_earth_objects'] ?? [];

        foreach ($data as $date => $objects) {
            foreach ($objects as $neo) {
                Asteroid::updateOrCreate(
                    [
                        'neo_reference_id' => $neo['neo_reference_id'],
                    ],
                    [
                        'name' => $neo['name'],
                        'is_hazardous' => $neo['is_potentially_hazardous_asteroid'],
                        'diameter' => $neo['estimated_diameter']['meters']['estimated_diameter_max'] ?? null,
                        'close_approach_date' => $date,
                        'miss_distance' => $neo['close_approach_data'][0]['miss_distance']['kilometers'] ?? null,
                        'velocity' => $neo['close_approach_data'][0]['relative_velocity']['kilometers_per_hour'] ?? null,
                    ]
                );
            }
        }

        return back()->with('success', 'Asteroid berhasil diambil dan disimpan');
    }
}
