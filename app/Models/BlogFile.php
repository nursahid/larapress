<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogFile extends Model
{
    use SoftDeletes;

    protected $table = 'blog_files';

    protected $primaryKey = 'id_blog_file';

    protected $fillable = [
        'user_id',
        'id_blog',
        'file_type',
        'file_name',
        'file_original_name',
        'file_size',
        'file_path',
        'file_width_height',
        'count',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'count' => 'integer',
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
}
