<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogComment extends Model
{
    protected $table = 'blog_comments';

    protected $primaryKey = 'id_blog_comment';

    protected $fillable = [
        'parent_id',
        'id_blog',
        'user_id',
        'comment_name',
        'email',
        'url',
        'comments',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'parent_id' => 'integer',
        ];
    }

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'id_blog', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id_blog_comment');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id_blog_comment');
    }
}
