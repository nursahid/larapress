<?php

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Page;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', function () {
    if (plugin_option('seo-meta-sitemap', 'enable_sitemap', '1') !== '1') {
        abort(404);
    }

    $posts = Blog::published()->publicVisible()->latest('published_at')->get(['slug', 'updated_at']);
    $categories = BlogCategory::orderBy('category_order')->get(['category_slug', 'updated_at']);
    $pages = Page::active()->get(['slug', 'updated_at']);

    $urls = [];
    $urls[] = ['loc' => url('/'), 'lastmod' => now()->toAtomString(), 'priority' => '1.0'];
    $urls[] = ['loc' => url('/blog'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'];

    foreach ($posts as $post) {
        $urls[] = [
            'loc' => url('/blog/'.$post->slug),
            'lastmod' => optional($post->updated_at)->toAtomString() ?: now()->toAtomString(),
            'priority' => '0.8',
        ];
    }
    foreach ($categories as $cat) {
        $urls[] = [
            'loc' => url('/blog/category/'.$cat->category_slug),
            'lastmod' => optional($cat->updated_at)->toAtomString() ?: now()->toAtomString(),
            'priority' => '0.6',
        ];
    }
    foreach ($pages as $page) {
        $urls[] = [
            'loc' => url('/page/'.$page->slug),
            'lastmod' => optional($page->updated_at)->toAtomString() ?: now()->toAtomString(),
            'priority' => '0.5',
        ];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
    foreach ($urls as $u) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>'.e($u['loc'])."</loc>\n";
        $xml .= '    <lastmod>'.e($u['lastmod'])."</lastmod>\n";
        $xml .= '    <priority>'.e($u['priority'])."</priority>\n";
        $xml .= "  </url>\n";
    }
    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('plugin.seo.sitemap');

Route::get('/robots.txt', function () {
    $content = "User-agent: *\nAllow: /\nDisallow: /admin/\nSitemap: ".url('/sitemap.xml')."\n";

    return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('plugin.seo.robots');
