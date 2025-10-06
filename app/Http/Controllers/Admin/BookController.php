<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('dashboard.admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('dashboard.admin.books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            // 'covers' => 'nullable|image|max:2048',
        ]);

        $book = Book::create($validated);

        if ($request->hasFile('covers')) {
            foreach ($request->file('covers') as $cover) {
                $book->addMedia($cover)->toMediaCollection('covers');
            }
        }

        return redirect()->route('books.index')->with('success', 'تم إضافة الكتاب بنجاح');
    }

    public function edit(Book $book)
    {
        return view('dashboard.admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'cover' => 'nullable|image|max:2048',
        ]);

        $book->update($validated);
        if ($request->hasFile('covers')) {
            foreach ($request->file('covers') as $cover) {
                $book->addMedia($cover)->toMediaCollection('covers');
            }
        }


        return redirect()->route('books.index')->with('success', 'تم تحديث الكتاب بنجاح');
    }

    public function destroy(Book $book)
    {
        $book->clearMediaCollection('cover');
        $book->delete();

        return redirect()->route('books.index')->with('success', 'تم حذف الكتاب بنجاح');
    }
}
