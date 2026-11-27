<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        'office_event_id',
        'title',
        'caption',
        'alt_text',
        'image_path',
        'category',
        'order',
        'is_featured',
        'is_published',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(OfficeEvent::class, 'office_event_id');
    }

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
        $filename = basename($cleanPath);

        // 1. Direct check: exact path in public/ (e.g. assets/Office/..., assets/images/...)
        if (file_exists(public_path($cleanPath))) {
            return asset($cleanPath);
        }

        // 2. Direct check in public/assets/Office/
        if (file_exists(public_path('assets/Office/' . $filename))) {
            return asset('assets/Office/' . $filename);
        }

        // 3. Direct check in public/assets/images/
        if (file_exists(public_path('assets/images/' . $filename))) {
            return asset('assets/images/' . $filename);
        }

        // 4. Direct check in public/storage/ (valid physical file through symlink or direct directory)
        if (file_exists(public_path('storage/' . $cleanPath))) {
            return asset('storage/' . $cleanPath);
        }
        if (file_exists(public_path('storage/office_gallery/' . $filename))) {
            return asset('storage/office_gallery/' . $filename);
        }

        // 5. Public storage disk exists -> serve securely via office-images.file route
        if (Storage::disk('public')->exists($cleanPath)) {
            return route('office-images.file', ['path' => $cleanPath]);
        }
        if (Storage::disk('public')->exists('office_gallery/' . $filename)) {
            return route('office-images.file', ['path' => 'office_gallery/' . $filename]);
        }

        // 6. Direct check in storage/app/public/
        if (file_exists(storage_path('app/public/office_gallery/' . $filename))) {
            return route('office-images.file', ['path' => 'office_gallery/' . $filename]);
        }
        if (file_exists(storage_path('app/public/' . $cleanPath))) {
            return route('office-images.file', ['path' => $cleanPath]);
        }

        // 7. If cleanPath is an assets/ path (standard default images)
        if (str_starts_with($cleanPath, 'assets/')) {
            return asset($cleanPath);
        }

        // 8. If file exists nowhere on disk, return professional fallback image
        return asset('assets/images/office.jpg');
    }
}

