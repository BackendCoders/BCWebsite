<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Author extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'designation',
        'photo',
        'bio',
        'linkedin_url',
        'twitter_url',
        'website_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class, 'author_id');
    }

    public function publishedBlogs(): HasMany
    {
        return $this->hasMany(Blog::class, 'author_id')
            ->where('is_published', true)
            ->latest('published_at');
    }

    public function getPhotoUrlAttribute(): string
    {
        if (empty($this->photo)) {
            return asset('assets/images/ceo.webp');
        }

        $path = ltrim(trim($this->photo), '/');
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset($path);
    }

    public function getProfileUrlAttribute(): string
    {
        return route('frontend.author', ['slug' => $this->slug]);
    }
}
