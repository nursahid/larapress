<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogFile;
use App\Models\BlogTag;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BlogController extends Controller
{
    public function home(Request $request): View
    {
        $perPage = max(3, (int) config_db('posts_per_page', 9));

        $featured = Blog::published()->publicVisible()
            ->with(['categories', 'user'])
            ->where('is_featured', true)
            ->latest('published_at')
            ->limit(3)
            ->get();

        $featuredIds = $featured->pluck('id')->all();

        $query = Blog::published()->publicVisible()
            ->with(['categories', 'tagList', 'user'])
            ->latest('published_at');

        if ($request->filled('category')) {
            $slug = (string) $request->string('category');
            $query->whereHas('categories', fn ($q) => $q->where('category_slug', $slug));
        } elseif (! empty($featuredIds)) {
            $query->whereNotIn('id', $featuredIds);
        }

        $posts = $query->paginate($perPage)->withQueryString();

        return view(theme_view('home'), array_merge($this->sidebarData(), [
            'featured' => $featured,
            'posts' => $posts,
            'activeCategorySlug' => $request->string('category')->toString(),
            'meta' => [
                'title' => config_db('site_name', 'LaraPress').' — '.config_db('site_tagline', 'Blog Editorial Modern'),
                'description' => config_db('site_description', ''),
            ],
        ]));
    }

    public function index(Request $request): View
    {
        $perPage = max(3, (int) config_db('posts_per_page', 9));
        $search = trim((string) $request->string('q'));
        $difficulty = trim((string) $request->string('difficulty'));

        $query = Blog::published()->publicVisible()
            ->with(['categories', 'tagList', 'user'])
            ->latest('published_at');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('preview_content', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('tags', 'like', "%{$search}%");
            });
        }

        if (in_array($difficulty, ['beginner', 'intermediate', 'advanced'], true)) {
            $query->where('difficulty_level', $difficulty);
        }

        $posts = $query->paginate($perPage)->withQueryString();

        return view(theme_view('index'), array_merge($this->sidebarData(), [
            'posts' => $posts,
            'archiveTitle' => $search !== '' ? 'Hasil Pencarian: "'.$search.'"' : 'Semua Artikel',
            'archiveSubtitle' => $search !== '' ? "Menampilkan {$posts->total()} artikel untuk kata kunci tersebut." : 'Jelajahi publikasi, tutorial, dan catatan teknis terbaru.',
            'search' => $search,
            'difficulty' => $difficulty,
            'meta' => [
                'title' => 'Arsip Artikel — '.config_db('site_name', 'LaraPress'),
                'description' => config_db('site_description', ''),
            ],
        ]));
    }

    public function category(string $slug): View
    {
        $category = BlogCategory::where('category_slug', $slug)->firstOrFail();
        $perPage = max(3, (int) config_db('posts_per_page', 9));

        $posts = $category->blogs()
            ->published()
            ->publicVisible()
            ->with(['categories', 'tagList', 'user'])
            ->latest('published_at')
            ->paginate($perPage);

        return view(theme_view('index'), array_merge($this->sidebarData(), [
            'posts' => $posts,
            'currentCategory' => $category,
            'archiveTitle' => 'Kategori: '.$category->category_name,
            'archiveSubtitle' => $category->category_description ?: 'Kumpulan artikel dalam kategori '.$category->category_name,
            'search' => '',
            'difficulty' => '',
            'meta' => [
                'title' => $category->category_name.' — '.config_db('site_name', 'LaraPress'),
                'description' => $category->category_description ?: config_db('site_description', ''),
            ],
        ]));
    }

    public function tag(string $slug): View
    {
        $tag = BlogTag::where('tag_slug', $slug)->firstOrFail();
        $perPage = max(3, (int) config_db('posts_per_page', 9));

        $posts = $tag->blogs()
            ->published()
            ->publicVisible()
            ->with(['categories', 'tagList', 'user'])
            ->latest('published_at')
            ->paginate($perPage);

        return view(theme_view('index'), array_merge($this->sidebarData(), [
            'posts' => $posts,
            'currentTag' => $tag,
            'archiveTitle' => 'Topik #'.$tag->tag_name,
            'archiveSubtitle' => "Artikel dengan label #{$tag->tag_name}",
            'search' => '',
            'difficulty' => '',
            'meta' => [
                'title' => '#'.$tag->tag_name.' — '.config_db('site_name', 'LaraPress'),
                'description' => "Kumpulan artikel bertag {$tag->tag_name}.",
            ],
        ]));
    }

    public function author(string $username): View
    {
        $author = User::where('username', $username)->where('active', true)->firstOrFail();
        $perPage = max(3, (int) config_db('posts_per_page', 9));

        $posts = $author->blogs()
            ->published()
            ->publicVisible()
            ->with(['categories', 'tagList', 'user'])
            ->latest('published_at')
            ->paginate($perPage);

        return view(theme_view('author'), array_merge($this->sidebarData(), [
            'author' => $author,
            'posts' => $posts,
            'meta' => [
                'title' => $author->fullname.' — Penulis '.config_db('site_name', 'LaraPress'),
                'description' => $author->bio ?: 'Artikel karya '.$author->fullname,
            ],
        ]));
    }

    public function show(string $slug): View
    {
        $blog = Blog::where('slug', $slug)
            ->with(['categories', 'tagList', 'user', 'files', 'rootComments'])
            ->firstOrFail();

        $canPreview = auth()->check() && in_array(auth()->user()->role, ['superadmin', 'admin', 'editor', 'author'], true);
        if (! $canPreview && ($blog->status !== 'publish' || ($blog->published_at && $blog->published_at->isFuture()) || $blog->visibility === 3)) {
            abort(404);
        }

        if ($blog->visibility === 2 && ! auth()->check()) {
            abort(403, 'Artikel ini khusus anggota terdaftar. Silakan masuk terlebih dahulu.');
        }

        $blog->increment('viewers');

        $categoryIds = $blog->categories->pluck('category_id')->all();
        $related = Blog::published()->publicVisible()
            ->where('id', '!=', $blog->id)
            ->when(! empty($categoryIds), fn ($q) => $q->whereHas('categories', fn ($c) => $c->whereIn('blog_category.category_id', $categoryIds)))
            ->with(['categories', 'user'])
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view(theme_view('show'), array_merge($this->sidebarData(), [
            'blog' => $blog,
            'renderedTitle' => $blog->renderedTitle(),
            'renderedContent' => $blog->renderedContent(),
            'related' => $related,
            'allowComments' => $blog->post_comment_status && config_db('allow_comments', '1') === '1',
            'meta' => [
                'title' => $blog->title.' — '.config_db('site_name', 'LaraPress'),
                'description' => $blog->description ?: $blog->excerpt(160),
            ],
        ]));
    }

    public function storeComment(Request $request, string $slug): RedirectResponse
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();

        if (! $blog->post_comment_status || config_db('allow_comments', '1') !== '1') {
            return back()->with('error', 'Komentar pada artikel ini sedang dinonaktifkan.');
        }

        $user = $request->user();
        $validated = $request->validate([
            'parent_id' => ['nullable', 'integer', 'min:0'],
            'comment_name' => [$user ? 'nullable' : 'required', 'string', 'max:150'],
            'email' => [$user ? 'nullable' : 'required', 'email', 'max:190'],
            'url' => ['nullable', 'url', 'max:255'],
            'comments' => ['required', 'string', 'min:3', 'max:3000'],
        ]);

        $parentId = (int) ($validated['parent_id'] ?? 0);
        if ($parentId > 0) {
            $parentExists = BlogComment::where('id_blog_comment', $parentId)
                ->where('id_blog', $blog->id)
                ->exists();
            if (! $parentExists) {
                $parentId = 0;
            }
        }

        $autoApprove = config_db('auto_approve_comments', '1') === '1'
            || ($user && in_array($user->role, ['superadmin', 'admin', 'editor'], true));

        BlogComment::create([
            'parent_id' => $parentId,
            'id_blog' => $blog->id,
            'user_id' => $user?->id,
            'comment_name' => $user ? $user->fullname : $validated['comment_name'],
            'email' => $user ? $user->email : $validated['email'],
            'url' => $validated['url'] ?? $user?->website,
            'comments' => strip_tags($validated['comments']),
            'is_active' => $autoApprove,
        ]);

        $msg = $autoApprove
            ? 'Komentar Anda berhasil dipublikasikan.'
            : 'Komentar Anda telah dikirim dan menunggu moderasi redaksi.';

        return back()->with('success', $msg);
    }

    public function downloadAttachment(int $id): StreamedResponse|RedirectResponse
    {
        $file = BlogFile::findOrFail($id);
        $relative = trim($file->file_path, '/').'/'.$file->file_name;

        if (! Storage::disk('public')->exists($relative)) {
            return back()->with('error', 'Berkas lampiran tidak ditemukan di penyimpanan.');
        }

        $file->increment('count');

        return Storage::disk('public')->download($relative, $file->file_original_name ?: $file->file_name);
    }

    /** @return array<string, mixed> */
    protected function sidebarData(): array
    {
        return [
            'categories' => BlogCategory::withCount(['blogs' => fn ($q) => $q->published()->publicVisible()])
                ->orderBy('category_order')
                ->get(),
            'popularPosts' => Blog::published()->publicVisible()
                ->with('categories')
                ->orderByDesc('viewers')
                ->limit(5)
                ->get(),
            'tagCloud' => BlogTag::withCount(['blogs' => fn ($q) => $q->published()->publicVisible()])
                ->orderByDesc('blogs_count')
                ->limit(15)
                ->get(),
        ];
    }
}
