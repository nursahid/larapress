<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plugin extends Model
{
    protected $table = 'plugins';

    protected $fillable = [
        'slug',
        'name',
        'description',
        'version',
        'author',
        'author_url',
        'entry_class',
        'icon',
        'is_active',
        'is_core',
        'requires_php',
        'requires_larapress',
        'manifest_json',
        'activated_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_core' => 'boolean',
            'manifest_json' => 'array',
            'activated_at' => 'datetime',
        ];
    }

    public function options(): HasMany
    {
        return $this->hasMany(PluginOption::class, 'plugin_slug', 'slug');
    }
}
