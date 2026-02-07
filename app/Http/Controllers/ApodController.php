<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApodController extends Controller
{
    public function index()
    {
        $response = Http::get(
            'https://api.nasa.gov/planetary/apod?api_key=TjPRKHhmfa6tAKGMjZiPnPF1iVTuFf565DiXeMMk'
        );

        $apod = $response->json();

        return view('apod.index', compact('apod'));
    }
}
