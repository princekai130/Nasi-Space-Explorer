<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;

class SolarSystemApiController extends Controller
{
    public function planet($name)
    {
        /** @var Response $response */
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'User-Agent' => 'Laravel Space Explorer Project'
        ])->get('https://api.le-systeme-solaire.net/rest/bodies', [
            'q' => $name
        ]);

        if (!$response->successful()) {
            return response()->json(['error' => 'API request failed'], 500);
        }

        $bodies = $response->json()['bodies'] ?? [];

        // cari planet yang benar
        foreach ($bodies as $body) {
            if (
                isset($body['englishName']) &&
                strtolower($body['englishName']) === strtolower($name) &&
                ($body['isPlanet'] ?? false) === true
            ) {
                return response()->json($body);
            }
        }

        return response()->json(['error' => 'Planet not found'], 404);
    }
}
