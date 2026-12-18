<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::latest()->paginate(15);

        return view('admin.pages.index', compact('pages'));
    }

    public function create(): View
    {
        $page = new Page(['type' => 'front', 'template' => 'default', 'is_active' => true]);

        return view('admin.pages.form', compact('page'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:500'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $slug = Str::slug($data['slug'] ?: $data['title']);
        if (Page::withTrashed()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::random(4);
        }

        Page::create([
            'title' => $data['title'],
            'slug' => $slug,
            'link' => $slug,
            'description' => $data['description'] ?? null,
            'keywords' => $data['keywords'] ?? null,
            'content' => $data['content'],
            'fresh_content' => $data['content'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman statis berhasil dibuat.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:500'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $page->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'keywords' => $data['keywords'] ?? null,
            'content' => $data['content'],
            'fresh_content' => $data['content'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return back()->with('success', 'Halaman berhasil dihapus.');
    }
}
