<?php

namespace App\Http\Controllers;

use App\Models\Apod;              
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; 

class AdminApodController extends Controller
{
    public function index()
    {
        $apods = Apod::orderBy('date', 'desc')->get();
        return view('admin.apod.index', compact('apods'));
    }

    public function fetch(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $date = $request->date;

        // ❗ CEK DUPLIKAT
        if (Apod::where('date', $date)->exists()) {
            return back()->with('error', 'APOD tanggal ini sudah ada di database.');
        }

        $response = Http::get('https://api.nasa.gov/planetary/apod', [
            'api_key' => env('NASA_API_KEY'),
            'date' => $date,
        ]);

        if (!$response->ok()) {
            return back()->with('error', 'Gagal mengambil data dari NASA.');
        }

        $data = $response->json();

        Apod::create([
            'date' => $data['date'],
            'title' => $data['title'],
            'image_url' => $data['url'],
            'media_type' => $data['media_type'],
            'explanation' => $data['explanation'],
            'published' => true,
        ]);

        return back()->with('success', 'APOD tanggal '.$date.' berhasil disimpan.');
    }

}
