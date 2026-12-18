<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $slug): View
    {
        $page = Page::active()->where('slug', $slug)->firstOrFail();

        return view(theme_view('page'), [
            'page' => $page,
            'categories' => BlogCategory::withCount(['blogs' => fn ($q) => $q->published()->publicVisible()])->orderBy('category_order')->get(),
            'popularPosts' => Blog::published()->publicVisible()->orderByDesc('viewers')->limit(5)->get(),
            'tagCloud' => BlogTag::limit(12)->get(),
            'meta' => [
                'title' => $page->title.' — '.config_db('site_name', 'LaraPress'),
                'description' => $page->description ?: config_db('site_description', ''),
            ],
        ]);
    }
}
