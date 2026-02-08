<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\Apod;

class ApodController extends Controller
{
    public function index()
    {
        $apods = Apod::where('published', true)
            ->latest('date')
            ->paginate(3);


        return view('apod.index', compact('apods'));
    }
}
