<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogCategory extends Model
{
    use SoftDeletes;

    protected $table = 'blog_category';

    protected $primaryKey = 'category_id';

    protected $fillable = [
        'category_name',
        'category_slug',
        'category_parent',
        'category_description',
        'category_order',
        'show_on_menu',
    ];

    protected function casts(): array
    {
        return [
            'show_on_menu' => 'boolean',
            'category_order' => 'integer',
            'category_parent' => 'integer',
        ];
    }

    public function blogs(): BelongsToMany
    {
        return $this->belongsToMany(
            Blog::class,
            'blog_post_categories',
            'category_id',
            'blog_id',
            'category_id',
            'id'
        );
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'category_parent', 'category_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'category_parent', 'category_id');
    }
}
