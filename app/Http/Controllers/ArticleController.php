<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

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
        Article::create($request->all());
        return redirect('/admin/articles')->with('success','Article added');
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
