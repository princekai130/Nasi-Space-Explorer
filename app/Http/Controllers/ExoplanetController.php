<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;

class ExoplanetController extends Controller
{
    public function index()
    {
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Laravel Space Explorer Project)',
            'Accept' => 'application/json',
        ])
        ->timeout(20)
        ->get(
            'https://exoplanetarchive.ipac.caltech.edu/TAP/sync',
            [
                'query' => 'select top 10 pl_name,hostname,disc_year,pl_rade,pl_orbper from ps',
                'format' => 'json'
            ]
        );

        if (!$response->successful()) {
            abort(503, 'NASA Exoplanet API unavailable');
        }

        $planets = $response->json();

        return view('planets.exoplanets', compact('planets'));
    }


}
