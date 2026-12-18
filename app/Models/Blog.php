<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Blog extends Model
{
    use SoftDeletes;

    protected $table = 'blogs';

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
        'preview_content',
        'image',
        'image_caption',
        'tags',
        'keywords',
        'description',
        'category',
        'post_type',
        'video_url',
        'status',
        'published_at',
        'visibility',
        'post_comment_status',
        'author',
        'is_featured',
        'is_slider',
        'viewers',
        'read_time',
        'difficulty_level',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'post_comment_status' => 'boolean',
            'is_featured' => 'boolean',
            'is_slider' => 'boolean',
            'visibility' => 'integer',
            'viewers' => 'integer',
            'read_time' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            BlogCategory::class,
            'blog_post_categories',
            'blog_id',
            'category_id',
            'id',
            'category_id'
        );
    }

    public function tagList(): BelongsToMany
    {
        return $this->belongsToMany(
            BlogTag::class,
            'blog_post_tags',
            'id_blog',
            'id_tag',
            'id',
            'id_tag'
        );
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class, 'id_blog', 'id');
    }

    public function rootComments(): HasMany
    {
        return $this->hasMany(BlogComment::class, 'id_blog', 'id')
            ->where('is_active', true)
            ->where('parent_id', 0)
            ->with(['replies' => fn ($q) => $q->where('is_active', true)->orderBy('created_at'), 'user'])
            ->latest();
    }

    public function files(): HasMany
    {
        return $this->hasMany(BlogFile::class, 'id_blog', 'id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'publish')
            ->where(function (Builder $q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopePublicVisible(Builder $query): Builder
    {
        return $query->where('visibility', 1);
    }

    public function coverUrl(): string
    {
        if (! $this->image) {
            return asset('storage/uploads/blogs/features/default-editorial-cover.png');
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, '/')) {
            return $this->image;
        }

        return asset('storage/'.ltrim($this->image, '/'));
    }

    public function renderedTitle(): string
    {
        return (string) apply_filters('filter_post_title', $this->title, $this);
    }

    public function renderedContent(): string
    {
        return (string) apply_filters('filter_post_content', $this->content, $this);
    }

    public function excerpt(int $limit = 160): string
    {
        $raw = $this->preview_content ?: strip_tags((string) $this->content);
        $excerpt = Str::limit(trim(preg_replace('/\s+/', ' ', $raw)), $limit);

        return (string) apply_filters('filter_post_excerpt', $excerpt, $this);
    }

    public static function estimateReadTime(string $html): int
    {
        $words = str_word_count(strip_tags($html));

        return max(1, (int) ceil($words / 200));
    }
}
