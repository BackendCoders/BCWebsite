<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class OfficeImage extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Workspace & Infrastructure',
        'Office Interior',
        'Team & People',
        'Meeting & Collaboration',
        'Work Environment',
        'Company Activities',
    ];

    protected $fillable = [
        'title',
        'caption',
        'alt_text',
        'image_path',
        'category',
        'order',
        'is_featured',
        'is_published',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'order' => 'integer',
    ];

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('id', 'desc');
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image_path)) {
            return asset('assets/images/office.jpg');
        }

        $path = trim($this->image_path);

        // If it's already an absolute URL, return as is
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $cleanPath = ltrim($path, '/');

        if (str_starts_with($cleanPath, 'assets/')) {
            return asset($cleanPath);
        }

        if (str_starts_with($cleanPath, 'storage/')) {
            return asset($cleanPath);
        }

        // Direct check in public directory
        if (file_exists(public_path($cleanPath))) {
            return asset($cleanPath);
        }

        // Direct check in public/assets/Office/
        if (file_exists(public_path('assets/Office/' . basename($cleanPath)))) {
            return asset('assets/Office/' . basename($cleanPath));
        }

        // Direct check in public/storage/ (valid symlink or physical directory)
        if (file_exists(public_path('storage/' . $cleanPath))) {
            return asset('storage/' . $cleanPath);
        }

        // Public storage disk without working symlink -> serve securely via office-images.file route
        if (Storage::disk('public')->exists($cleanPath)) {
            return route('office-images.file', ['path' => $cleanPath]);
        }
        if (Storage::disk('public')->exists('office_gallery/' . basename($cleanPath))) {
            return route('office-images.file', ['path' => 'office_gallery/' . basename($cleanPath)]);
        }

        // If file exists nowhere on disk, return professional fallback image
        return asset('assets/images/office.jpg');
    }
}

