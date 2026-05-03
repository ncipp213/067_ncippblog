<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(6);
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:5',
            'summary' => 'required',
            'content' => 'required',
            'published_date' => 'required|date',
            'image_url' => 'nullable|url'
        ]);

        Article::create($validated);
        return redirect()->route('articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $article = Article::findOrFail($id);
        return view('articles.show', compact('article'));
    }

    public function edit(string $id)
    {
        $article = Article::findOrFail($id);
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request,string $id)
    {
        $article = Article::findOrFail($id);
        $request->validate([
            'title' => 'required|min:5',
            'summary' => 'required',
            'content' => 'required',
            'published_date' => 'required|date',
            'image_url' => 'nullable|url'
        ]);
        $article->update($request->all());
        return redirect()->route('articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Artikel dihapus.');
    }
}