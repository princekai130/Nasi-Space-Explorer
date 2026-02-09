<?php

namespace App\Http\Controllers;

use App\Models\Planet;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Client\Response;


class PlanetController extends Controller
{
    public function userIndex()
    {
        $planets = Planet::where('published', true)
            ->get()
            ->map(function ($p) {
                return [
                    'id'           => $p->id,
                    'name'         => $p->name,
                    'english_name' => $p->english_name,
                    'image_url'    => $p->image_url
                        ?: 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa',
                ];
            });

        return view('planets.index', [
            'planets' => $planets
        ]);
    }

    public function show(Planet $planet)
    {
        // Ambil data tambahan dari API 
        $apiPlanet = null;

        try {
            /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.solar.key'),
            ])->get("https://api.le-systeme-solaire.net/rest/bodies/{$planet->name}");

            if ($response->ok()) {
                $apiPlanet = $response->json();
            }
        } catch (\Exception $e) {
        }

        return view('planets.show', [
            'planet'     => $planet,
            'apiPlanet'  => $apiPlanet,
        ]);
    }

}
