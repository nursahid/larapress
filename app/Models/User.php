<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected $fillable = [
        'fullname',
        'username',
        'email',
        'email_verified_at',
        'password',
        'avatar',
        'bio',
        'job',
        'website',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'role',
        'active',
        'last_login',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login' => 'datetime',
            'active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function getNameAttribute(): string
    {
        return $this->fullname ?: $this->username;
    }

    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class, 'user_id');
    }

    public function contributorApplications(): HasMany
    {
        return $this->hasMany(ContributorApplication::class, 'user_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(FileItem::class, 'user_id');
    }

    public function avatarUrl(): string
    {
        if ($this->avatar && str_starts_with($this->avatar, 'http')) {
            return $this->avatar;
        }
        if ($this->avatar) {
            return asset('storage/'.ltrim($this->avatar, '/'));
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->fullname ?: $this->username).'&background=1e293b&color=ffffff';
    }
}
