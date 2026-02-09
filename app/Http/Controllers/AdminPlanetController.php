<?php

namespace App\Http\Controllers;

use App\Models\Planet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminPlanetController extends Controller
{
    public function index()
    {
        $planets = Planet::latest()->get();
        return view('admin.planets.index', compact('planets'));
    }

    public function fetch()
    {
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('SOLAR_SYSTEM_API_KEY'),
                'Accept'        => 'application/json',
            ])
            ->timeout(60)
            ->retry(3, 2000)
            ->get('https://api.le-systeme-solaire.net/rest/bodies/');

        if (!$response->ok()) {
            dd(
                'HTTP STATUS: ' . $response->status(),
                $response->body()
            );
        }

        $bodies = $response->json('bodies');

        if (!$bodies) {
            return back()->with('error', 'Data planet kosong');
        }

        foreach ($bodies as $body) {

            if (!in_array($body['bodyType'], ['Planet', 'Moon'])) {
                continue;
            }

            $imageMap = [
            'Mercury' => 'https://images.unsplash.com/photo-1580428180121-5c63b08a3a2c',
            'Venus'   => 'https://images.unsplash.com/photo-1614728263952-84ea256f9679',
            'Earth'   => 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa',
            'Mars'    => 'https://images.unsplash.com/photo-1580428180121-5c63b08a3a2c',
            'Jupiter' => 'https://images.unsplash.com/photo-1614313913007-2b4ae8ce32d6',
            'Saturn'  => 'https://images.unsplash.com/photo-1614728894747-a83421e2b9c9',
            'Moon'    => 'https://images.unsplash.com/photo-1541872703-74c5e44368f9',
            ];

            $imageUrl = $imageMap[$body['englishName']] ?? null;

            Planet::updateOrCreate(
                ['name' => $body['id']],
                [
                    'english_name' => $body['englishName'] ?? null,
                    'type'         => strtolower($body['bodyType']),
                    'gravity'      => $body['gravity'] ?? null,
                    'radius'       => $body['meanRadius'] ?? null,
                    'density'      => $body['density'] ?? null,
                    'moons'        => isset($body['moons']) ? count($body['moons']) : 0,
                    'image_url'    => "https://source.unsplash.com/800x600/?planet,{$body['englishName']},space",

                    'source'       => 'Solar System OpenData',
                    'published'    => true,
                ]
            );

        }

        return back()->with('success', 'Planet berhasil di-fetch');
    }

}
