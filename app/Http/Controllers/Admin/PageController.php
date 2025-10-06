<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\HandlesMediaAndSeo;
use App\Models\Page;
use Illuminate\Http\Request;
use Str;

class PageController extends Controller
{
    use HandlesMediaAndSeo;

    public function index()
    {
        $pages = Page::latest()->paginate(10);
        return view('dashboard.admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('dashboard.admin.pages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $page = Page::create(array_merge($data, [
            'slug' => Str::slug($request->title),
        ]));

        $this->handleMedia($page, $request);
        return redirect()->route('pages.index')->with('success', 'تم إنشاء الصفحة بنجاح');
    }

    public function edit(Page $page)
    {
        return view('dashboard.admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $page->update($data);
        $this->handleMedia($page, $request);

        return redirect()->route('pages.index')->with('success', 'تم التحديث بنجاح');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('pages.index')->with('success', 'تم الحذف بنجاح');
    }
}
