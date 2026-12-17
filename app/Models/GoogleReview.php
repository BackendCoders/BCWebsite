<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

class GoogleReview extends Model
{
    public static function tablesReady(): bool
    {
        try {
            return Schema::hasTable('google_reviews') && Schema::hasTable('google_review_integrations');
        } catch (Throwable) {
            return false;
        }
    }
    protected $fillable = [
        'google_review_id', 'reviewer_name', 'reviewer_profile_photo_url', 'rating', 'comment',
        'review_created_at', 'review_updated_at', 'google_review_url', 'source',
        'last_synchronized_at', 'featured',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'review_created_at' => 'datetime',
            'review_updated_at' => 'datetime',
            'last_synchronized_at' => 'datetime',
            'featured' => 'boolean',
        ];
    }
}
