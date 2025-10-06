<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('dashboard.admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('dashboard.admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $article = Article::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] ?? null,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $article->addMedia($image)->toMediaCollection('images');
            }
        }


        return redirect()->route('articles.index')->with('success', 'تم إضافة المقال بنجاح');
    }

    public function edit(Article $article)
    {
        return view('dashboard.admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $article->update($validated);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $article->addMedia($image)->toMediaCollection('images');
            }
        }

        return redirect()->route('articles.index')->with('success', 'تم تحديث المقال بنجاح');
    }

    public function destroy(Article $article)
    {
        $article->clearMediaCollection('images');
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'تم حذف المقال بنجاح');
    }
}
