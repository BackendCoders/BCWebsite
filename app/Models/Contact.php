<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Contact extends Model
{
    public const REVIEW_STATUSES = [
        'not_eligible' => 'Not Yet Eligible',
        'eligible' => 'Eligible for Review Request',
        'request_sent' => 'Request Sent',
        'follow_up_due' => 'Follow-up Due',
        'review_received' => 'Review Received',
        'completed' => 'Completed',
        'opted_out' => 'Opted Out',
    ];

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'message',
        'project_name',
        'project_completed_at',
        'visitor_id',
        'ip_address',
        'user_agent',
        'browser',
        'os',
        'device_type',
        'referrer',
        'landing_page',
        'consent_status',
        'session_id',
        'status',
        'review_requested_at',
        'review_status',
        'review_last_contacted_at',
        'review_follow_up_at',
        'review_received_at',
        'review_opted_out',
    ];

    protected $casts = [
        'project_completed_at' => 'date',
        'review_requested_at' => 'datetime',
        'review_last_contacted_at' => 'datetime',
        'review_follow_up_at' => 'date',
        'review_received_at' => 'datetime',
        'review_opted_out' => 'boolean',
    ];

    public static function reviewWorkflowReady(): bool
    {
        return Schema::hasTable('contacts')
            && Schema::hasColumn('contacts', 'review_status')
            && Schema::hasColumn('contacts', 'review_received_at')
            && Schema::hasColumn('contacts', 'review_opted_out');
    }

    /**
     * Get the full name attribute.
     */
    public function getFullNameAttribute(): string
    {
        $fullName = trim($this->first_name . ' ' . $this->last_name);
        return $fullName !== '' ? $fullName : ($this->first_name ?? 'Anonymous');
    }

    public function googleReviewInviteMessage(?string $reviewUrl = null): string
    {
        $url = $reviewUrl ?: config('services.google_business.review_url', 'https://g.page/r/CV9oD5gxne7gEBM/review');
        $clientName = $this->full_name !== 'Anonymous' ? $this->full_name : 'Client';
        $projectLine = filled($this->project_name)
            ? "Thank you for choosing Backend Coders India for your {$this->project_name} project."
            : 'Thank you for choosing Backend Coders India for your project.';

        return "Hello {$clientName},\n\n"
            . "{$projectLine}\n\n"
            . "We would appreciate it if you could share your honest experience with us on Google. Your feedback helps us improve our services and helps other businesses make informed decisions.\n\n"
            . "Share your feedback here:\n{$url}\n\n"
            . "Thank you for your valuable time.\n\n"
            . 'Backend Coders India';
    }

    public function whatsAppReviewUrl(?string $reviewUrl = null): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if (! $digits || strlen($digits) < 10) {
            return null;
        }

        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        }

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($this->googleReviewInviteMessage($reviewUrl));
    }

    /**
     * Count total submissions associated with this visitor ID.
     */
    public function getVisitorTotalSubmissionsAttribute(): int
    {
        if (empty($this->visitor_id)) {
            return 1;
        }

        $contactCount = Contact::where('visitor_id', $this->visitor_id)->count();
        $appCount = CareerApplication::where('visitor_id', $this->visitor_id)->count();

        return $contactCount + $appCount;
    }
}
