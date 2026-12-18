<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuGroup extends Model
{
    protected $table = 'menu_group';

    protected $fillable = [
        'title',
        'slug',
        'description',
    ];

    public function menus(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'group_id')->orderBy('position');
    }
}
