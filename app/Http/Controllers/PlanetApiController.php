<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class PlanetApiController extends Controller
{
    public function index()
    {
        $response = Http::get('https://api.le-systeme-solaire.net/rest/bodies/');

        if (!$response->successful()) {
            // Tampilkan halaman dengan pesan, BUKAN crash
            return view('planets.api-unavailable');
        }

        $data = $response->json();

        if (!isset($data['bodies'])) {
            return view('planets.api-unavailable');
        }

        $planets = collect($data['bodies'])->filter(function ($body) {
            return isset($body['isPlanet']) && $body['isPlanet'] === true;
        });

        return view('planets.api-index', compact('planets'));
    }



    public function show($id)
    {
        $response = Http::get("https://api.le-systeme-solaire.net/rest/bodies/{$id}");

        if (!$response->successful()) {
            return abort(404, 'Planet not found');
        }

        $planet = $response->json();

        return view('planets.api-show', compact('planet'));
    }

}
