<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;


class ArticleController extends Controller
{
    // ADMIN
    public function index()
    {
        $articles = Article::all();
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $topic = trim($request->topic);
        $category = strtolower($request->category);

        $prompt = "
        Tulis artikel astronomi tentang {$topic}.
        Kategori: {$category}.
        Gunakan Bahasa Indonesia.
        Gaya: dokumenter NASA, ilmiah tapi mudah dipahami.
        Panjang: 3 paragraf.
        ";

        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent?key=' . env('GEMINI_API_KEY'),
            [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]
        );

        if ($response->failed()) {
            return back()->withErrors('Gagal generate artikel AI');
        }

        $content = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? null;

        if (!$content) {
            return back()->withErrors('Konten AI kosong');
        }

        $image = $this->getPexelsImage($topic, $category)
            ?? "https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?auto=format&fit=crop&w=1600&q=80";

        Article::create([
            'topic'    => $topic,
            'category' => $category,
            'title'    => ucfirst($topic),
            'content'  => nl2br($content),
            'image'    => $image,
            'source'   => 'Gemini AI + Pexels',
        ]);

        return redirect('/admin/articles')->with('success', 'Article berhasil dibuat');
    }


    private function getPexelsImage($topic, $category)
    {
        $query = match ($category) {
            'planet' => "{$topic} planet space",
            'blackhole' => "black hole space",
            'nebula' => "{$topic} nebula space",
            'galaxy' => "{$topic} galaxy space",
            default => "{$topic} astronomy space"
        };
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders([
            'Authorization' => env('PEXELS_API_KEY')
        ])->get('https://api.pexels.com/v1/search', [
            'query' => $query,
            'per_page' => 10
        ]);

        if ($response->failed()) {
            return null;
        }

        $photos = $response->json()['photos'] ?? [];

        return $photos
            ? $photos[array_rand($photos)]['src']['large']
            : null;
    }


    private function generatePlanetContent(array $data): string
    {
        return "
        <p><strong>{$data['englishName']}</strong> adalah salah satu objek langit dalam Tata Surya.</p>

        <ul>
            <li>Gravity: {$data['gravity']} m/s²</li>
            <li>Radius: {$data['meanRadius']} km</li>
            <li>Density: {$data['density']}</li>
            <li>Moons: " . (isset($data['moons']) ? count($data['moons']) : 0) . "</li>
        </ul>

        <p>Planet ini termasuk dalam kategori <strong>{$data['bodyType']}</strong>.</p>
        ";
    }


    public function edit($id)
    {
        $article = Article::findOrFail($id);
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        $article->update($request->all());
        return redirect('/admin/articles')->with('success','Article updated');
    }

    public function destroy($id)
    {
        Article::findOrFail($id)->delete();
        return back()->with('success','Article deleted');
    }

    // USER
    public function userIndex()
    {
        $articles = Article::all();
        return view('articles.index', compact('articles'));
    }


    public function show($id)
    {
        $article = Article::findOrFail($id);
        return view('articles.show', compact('article'));
    }
}
