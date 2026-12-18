<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConfigCategory extends Model
{
    protected $table = 'config_category';

    protected $fillable = [
        'category_name',
        'category_order',
    ];

    public function configs(): HasMany
    {
        return $this->hasMany(ConfigItem::class, 'config_category')->orderBy('config_order');
    }
}
