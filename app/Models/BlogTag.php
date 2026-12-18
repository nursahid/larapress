<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BlogTag extends Model
{
    protected $table = 'blog_tags';

    protected $primaryKey = 'id_tag';

    public $timestamps = false;

    protected $fillable = [
        'tag_name',
        'tag_slug',
    ];

    public function blogs(): BelongsToMany
    {
        return $this->belongsToMany(
            Blog::class,
            'blog_post_tags',
            'id_tag',
            'id_blog',
            'id_tag',
            'id'
        );
    }
}
