<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConfigItem extends Model
{
    protected $table = 'config';

    protected $fillable = [
        'config_name',
        'config_value',
        'config_category',
        'config_core',
        'jenis',
        'config_order',
        'config_description',
    ];

    protected function casts(): array
    {
        return [
            'config_core' => 'boolean',
            'config_category' => 'integer',
            'config_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ConfigCategory::class, 'config_category');
    }
}
