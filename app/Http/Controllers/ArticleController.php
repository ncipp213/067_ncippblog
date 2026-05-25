<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ArticleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
        ];
    }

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
        // Validasi dari server (backend)
        $validated = $request->validate([
            'title'          => 'required|min:5',
            'summary'        => 'required|min:10',
            'content'        => 'required|min:20',
            'published_date' => 'required|date',
            'image_type'     => 'nullable|in:url,file',
            'image_url'      => 'nullable|url',
            'image_file'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Proses gambar
        $imagePath = null;
        if ($request->image_type == 'url' && $request->filled('image_url')) {
            $imagePath = $request->image_url;
        } elseif ($request->image_type == 'file' && $request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('articles', $filename, 'public');
            $imagePath = Storage::url($path);
        }

        $validated['image_url'] = $imagePath;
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

    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title'          => 'required|min:5',
            'summary'        => 'required|min:10',
            'content'        => 'required|min:20',
            'published_date' => 'required|date',
            'image_type'     => 'nullable|in:url,file',
            'image_url'      => 'nullable|url',
            'image_file'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Proses gambar baru
        $imagePath = $article->image_url; // default pakai yang lama
        if ($request->image_type == 'url' && $request->filled('image_url')) {
            $imagePath = $request->image_url;
        } elseif ($request->image_type == 'file' && $request->hasFile('image_file')) {
            // Hapus file lama jika berasal dari upload (bukan URL)
            if ($article->image_url && !filter_var($article->image_url, FILTER_VALIDATE_URL)) {
                $oldPath = str_replace('/storage/', '', $article->image_url);
                Storage::disk('public')->delete($oldPath);
            }
            $file = $request->file('image_file');
            $filename = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('articles', $filename, 'public');
            $imagePath = Storage::url($path);
        }

        $validated['image_url'] = $imagePath;
        $article->update($validated);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        // Hapus file gambar jika berasal dari upload (bukan URL)
        if ($article->image_url && !filter_var($article->image_url, FILTER_VALIDATE_URL)) {
            $oldPath = str_replace('/storage/', '', $article->image_url);
            Storage::disk('public')->delete($oldPath);
        }
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Artikel dihapus.');
    }
}