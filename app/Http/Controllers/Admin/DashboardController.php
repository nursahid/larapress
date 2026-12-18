<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\FileItem;
use App\Models\Page;
use App\Models\Plugin;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_posts' => Blog::count(),
            'published_posts' => Blog::where('status', 'publish')->count(),
            'draft_posts' => Blog::where('status', 'draft')->count(),
            'total_views' => (int) Blog::sum('viewers'),
            'total_comments' => BlogComment::count(),
            'pending_comments' => BlogComment::where('is_active', false)->count(),
            'total_files' => FileItem::count(),
            'active_plugins' => Plugin::where('is_active', true)->count(),
            'total_plugins' => Plugin::count(),
            'total_pages' => Page::count(),
            'total_users' => User::count(),
            'active_theme' => active_theme(),
        ];

        $recentPosts = Blog::with(['categories', 'user'])->latest()->limit(6)->get();
        $recentComments = BlogComment::with('blog')->latest()->limit(6)->get();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'recentComments'));
    }
}
