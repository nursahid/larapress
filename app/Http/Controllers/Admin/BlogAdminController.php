<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogAdminController extends Controller
{
    public function index(Request $request): View
    {
        $query = Blog::with(['categories', 'user'])->latest();

        if ($request->filled('q')) {
            $q = trim((string) $request->string('q'));
            $query->where(fn ($sub) => $sub->where('title', 'like', "%{$q}%")->orWhere('slug', 'like', "%{$q}%"));
        }

        if ($request->filled('status') && in_array($request->string('status')->toString(), ['publish', 'draft', 'scheduled'], true)) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->user()->role === 'author') {
            $query->where('user_id', $request->user()->id);
        }

        $blogs = $query->paginate(15)->withQueryString();

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create(): View
    {
        $categories = BlogCategory::orderBy('category_order')->get();
        $tags = BlogTag::orderBy('tag_name')->get();
        $blog = new Blog([
            'status' => 'publish',
            'visibility' => 1,
            'post_comment_status' => true,
            'post_type' => 'text',
        ]);

        return view('admin.blogs.form', compact('blog', 'categories', 'tags'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBlog($request);
        $slug = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['title']);

        $status = $data['status'];
        if ($request->user()->role === 'author' && ! $request->user()->can('blogs.publish')) {
            $status = 'draft';
        }

        $blog = Blog::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'slug' => $slug,
            'content' => $data['content'],
            'preview_content' => ($data['preview_content'] ?? null) ?: Str::limit(strip_tags($data['content']), 220),
            'image' => $data['image'] ?? null,
            'image_caption' => $data['image_caption'] ?? null,
            'tags' => implode(',', $this->resolveTagNames($data['tag_ids'] ?? [], $data['new_tags'] ?? '')),
            'keywords' => $data['keywords'] ?? null,
            'description' => $data['description'] ?? null,
            'category' => (string) (($data['category_ids'][0] ?? 1)),
            'post_type' => $data['post_type'] ?? 'text',
            'video_url' => $data['video_url'] ?? null,
            'status' => $status,
            'published_at' => ($data['published_at'] ?? null) ?: ($status === 'publish' ? now() : null),
            'visibility' => (int) ($data['visibility'] ?? 1),
            'post_comment_status' => $request->boolean('post_comment_status', true),
            'author' => $request->user()->fullname,
            'is_featured' => $request->boolean('is_featured'),
            'is_slider' => $request->boolean('is_slider'),
            'read_time' => ($data['read_time'] ?? null) ?: Blog::estimateReadTime($data['content']),
            'difficulty_level' => $data['difficulty_level'] ?? null,
        ]);

        $this->syncRelations($blog, $data['category_ids'] ?? [], $data['tag_ids'] ?? [], $data['new_tags'] ?? '');

        if ($blog->status === 'publish') {
            do_action('blog_published', $blog);
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(Request $request, Blog $blog): View
    {
        if ($request->user()->role === 'author' && $blog->user_id !== $request->user()->id) {
            abort(403);
        }

        $blog->load(['categories', 'tagList']);
        $categories = BlogCategory::orderBy('category_order')->get();
        $tags = BlogTag::orderBy('tag_name')->get();

        return view('admin.blogs.form', compact('blog', 'categories', 'tags'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        if ($request->user()->role === 'author' && $blog->user_id !== $request->user()->id) {
            abort(403);
        }

        $data = $this->validateBlog($request, $blog->id);
        $slug = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['title'], $blog->id);
        $wasPublished = $blog->status === 'publish';

        $status = $data['status'];
        if ($request->user()->role === 'author' && ! $request->user()->can('blogs.publish') && $status === 'publish') {
            $status = 'draft';
        }

        $blog->update([
            'title' => $data['title'],
            'slug' => $slug,
            'content' => $data['content'],
            'preview_content' => ($data['preview_content'] ?? null) ?: Str::limit(strip_tags($data['content']), 220),
            'image' => $data['image'] ?? $blog->image,
            'image_caption' => $data['image_caption'] ?? null,
            'tags' => implode(',', $this->resolveTagNames($data['tag_ids'] ?? [], $data['new_tags'] ?? '')),
            'keywords' => $data['keywords'] ?? null,
            'description' => $data['description'] ?? null,
            'category' => (string) (($data['category_ids'][0] ?? $blog->category)),
            'post_type' => $data['post_type'] ?? 'text',
            'video_url' => $data['video_url'] ?? null,
            'status' => $status,
            'published_at' => ($data['published_at'] ?? null) ?: ($status === 'publish' ? ($blog->published_at ?? now()) : null),
            'visibility' => (int) ($data['visibility'] ?? 1),
            'post_comment_status' => $request->boolean('post_comment_status', true),
            'is_featured' => $request->boolean('is_featured'),
            'is_slider' => $request->boolean('is_slider'),
            'read_time' => ($data['read_time'] ?? null) ?: Blog::estimateReadTime($data['content']),
            'difficulty_level' => $data['difficulty_level'] ?? null,
        ]);

        $this->syncRelations($blog, $data['category_ids'] ?? [], $data['tag_ids'] ?? [], $data['new_tags'] ?? '');

        if (! $wasPublished && $blog->status === 'publish') {
            do_action('blog_published', $blog);
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Request $request, Blog $blog): RedirectResponse
    {
        if ($request->user()->role === 'author' && $blog->user_id !== $request->user()->id) {
            abort(403);
        }

        $blog->delete();

        return back()->with('success', 'Artikel dipindahkan ke tempat sampah.');
    }

    /** @return array<string, mixed> */
    protected function validateBlog(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'preview_content' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_caption' => ['nullable', 'string', 'max:255'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'post_type' => ['nullable', 'in:text,video,gallery'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'in:publish,draft,scheduled'],
            'published_at' => ['nullable', 'date'],
            'visibility' => ['nullable', 'in:1,2,3'],
            'read_time' => ['nullable', 'integer', 'min:1', 'max:180'],
            'difficulty_level' => ['nullable', 'in:beginner,intermediate,advanced'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:blog_category,category_id'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:blog_tags,id_tag'],
            'new_tags' => ['nullable', 'string', 'max:255'],
        ]);
    }

    protected function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'artikel-'.Str::random(6);
        $slug = $base;
        $i = 2;

        while (Blog::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /** @return array<int, string> */
    protected function resolveTagNames(array $tagIds, string $newTags): array
    {
        $names = BlogTag::whereIn('id_tag', $tagIds)->pluck('tag_name')->all();
        foreach (array_filter(array_map('trim', explode(',', $newTags))) as $name) {
            $names[] = $name;
        }

        return array_values(array_unique($names));
    }

    protected function syncRelations(Blog $blog, array $categoryIds, array $tagIds, string $newTags): void
    {
        if (! empty($categoryIds)) {
            $blog->categories()->sync($categoryIds);
        }

        $finalTagIds = array_map('intval', $tagIds);
        foreach (array_filter(array_map('trim', explode(',', $newTags))) as $tagName) {
            $slug = Str::slug($tagName);
            if ($slug === '') {
                continue;
            }
            $tag = BlogTag::firstOrCreate(['tag_slug' => $slug], ['tag_name' => $tagName]);
            $finalTagIds[] = $tag->id_tag;
        }
        $blog->tagList()->sync(array_values(array_unique($finalTagIds)));
    }
}
