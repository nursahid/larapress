<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryTagController extends Controller
{
    public function index(): View
    {
        $categories = BlogCategory::withCount('blogs')->orderBy('category_order')->get();
        $tags = BlogTag::withCount('blogs')->orderBy('tag_name')->get();

        return view('admin.taxonomy.index', compact('categories', 'tags'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_name' => ['required', 'string', 'max:150'],
            'category_slug' => ['nullable', 'string', 'max:170'],
            'category_description' => ['nullable', 'string', 'max:1000'],
            'category_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($data['category_slug'] ?: $data['category_name']);
        if (BlogCategory::withTrashed()->where('category_slug', $slug)->exists()) {
            $slug .= '-'.Str::random(4);
        }

        BlogCategory::create([
            'category_name' => $data['category_name'],
            'category_slug' => $slug,
            'category_description' => $data['category_description'] ?? null,
            'category_order' => (int) ($data['category_order'] ?? 0),
            'show_on_menu' => $request->boolean('show_on_menu', true),
        ]);

        return back()->with('success', 'Kategori blog berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, BlogCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'category_name' => ['required', 'string', 'max:150'],
            'category_description' => ['nullable', 'string', 'max:1000'],
            'category_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $category->update([
            'category_name' => $data['category_name'],
            'category_description' => $data['category_description'] ?? null,
            'category_order' => (int) ($data['category_order'] ?? $category->category_order),
            'show_on_menu' => $request->boolean('show_on_menu', true),
        ]);

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroyCategory(BlogCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function storeTag(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tag_name' => ['required', 'string', 'max:100'],
        ]);

        $slug = Str::slug($data['tag_name']);
        BlogTag::firstOrCreate(['tag_slug' => $slug], ['tag_name' => $data['tag_name']]);

        return back()->with('success', 'Tag berhasil disimpan.');
    }

    public function destroyTag(BlogTag $tag): RedirectResponse
    {
        $tag->delete();

        return back()->with('success', 'Tag berhasil dihapus.');
    }
}
