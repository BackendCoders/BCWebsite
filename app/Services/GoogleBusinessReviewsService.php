<?php

namespace App\Services;

use App\Models\GoogleReview;
use App\Models\GoogleReviewIntegration;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use RuntimeException;
use Throwable;

class GoogleBusinessReviewsService
{
    private const SCOPE = 'https://www.googleapis.com/auth/business.manage';
    private const API_BASE = 'https://businessprofilereviews.googleapis.com/v1alpha';
    private const HOMEPAGE_CACHE_KEY = 'google_business_reviews.homepage';

    public function cachedHomepageData(int $limit = 6): array
    {
        $fallback = [
            'display_enabled' => true,
            'integration' => null,
            'reviews' => collect(),
            'review_url' => config('services.google_business.review_url'),
            'reviews_url' => config('services.google_business.reviews_url') ?: config('services.google_business.maps_cid_url'),
        ];

        if (! GoogleReview::tablesReady()) {
            return $fallback;
        }

        try {
            return Cache::remember(self::HOMEPAGE_CACHE_KEY.'.'.$limit, now()->addMinutes(30), function () use ($limit) {
                $integration = GoogleReviewIntegration::query()->first();
                $displayEnabled = $integration?->display_enabled ?? true;
                $reviews = $displayEnabled
                    ? GoogleReview::query()
                        ->orderByDesc('featured')
                        ->orderByDesc('review_created_at')
                        ->orderByDesc('id')
                        ->limit($limit)
                        ->get()
                    : collect();

                return [
                    'display_enabled' => $displayEnabled,
                    'integration' => $integration,
                    'reviews' => $reviews,
                    'review_url' => config('services.google_business.review_url'),
                    'reviews_url' => config('services.google_business.reviews_url') ?: config('services.google_business.maps_cid_url'),
                ];
            });
        } catch (Throwable $exception) {
            Log::warning('Unable to load cached Google Business reviews for homepage.', [
                'exception' => $exception->getMessage(),
            ]);

            return $fallback;
        }
    }

    public function clearCache(): void
    {
        Cache::forget(self::HOMEPAGE_CACHE_KEY.'.6');
        Cache::forget(self::HOMEPAGE_CACHE_KEY.'.9');
        Cache::forget(self::HOMEPAGE_CACHE_KEY.'.12');
    }

    public function isConfigured(): bool
    {
        return filled(config('services.google_business.client_id'))
            && filled(config('services.google_business.client_secret'))
            && filled(config('services.google_business.redirect_uri'))
            && filled(config('services.google_business.location_id'));
    }

    public function oauthAuthorizationUrl(string $state): string
    {
        $this->assertConfigured();

        return 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google_business.client_id'),
            'redirect_uri' => config('services.google_business.redirect_uri'),
            'response_type' => 'code',
            'scope' => self::SCOPE,
            'access_type' => 'offline',
            'prompt' => 'consent',
            'include_granted_scopes' => 'true',
            'state' => $state,
        ]);
    }

    public function connectWithAuthorizationCode(string $code): void
    {
        $this->assertConfigured();
        $response = Http::asForm()->acceptJson()->timeout(20)->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => config('services.google_business.client_id'),
            'client_secret' => config('services.google_business.client_secret'),
            'redirect_uri' => config('services.google_business.redirect_uri'),
            'grant_type' => 'authorization_code',
        ]);

        if (! $response->successful() || ! $response->json('access_token')) {
            throw new RuntimeException('Google OAuth token exchange failed (HTTP '.$response->status().'). Check the OAuth client and redirect URI.');
        }

        $integration = GoogleReviewIntegration::firstOrCreate([]);
        $integration->access_token = $response->json('access_token');
        $integration->access_token_expires_at = now()->addSeconds(max(60, (int) $response->json('expires_in', 3600)));
        if (filled($response->json('refresh_token'))) {
            $integration->refresh_token = $response->json('refresh_token');
        }
        $integration->save();
    }

    public function sync(): int
    {
        $this->assertConfigured();
        if (! GoogleReview::tablesReady()) {
            throw new RuntimeException('Google Reviews database tables are not migrated yet. Run php artisan migrate.');
        }

        $integration = GoogleReviewIntegration::firstOrCreate([]);
        $locationId = trim((string) config('services.google_business.location_id'));
        $locationName = str_starts_with($locationId, 'locations/') ? $locationId : 'locations/'.$locationId;

        try {
            $token = $this->accessToken($integration);
            $summaryResponse = $this->authorizedGet(self::API_BASE.'/'.$locationName.'/reviewSummary', $token);
            $summary = $summaryResponse->json();
            if (! is_array($summary)
                || filter_var($summary['reviewCount'] ?? null, FILTER_VALIDATE_INT) === false
                || ! is_numeric($summary['averageRating'] ?? null)
                || (int) $summary['reviewCount'] < 0
                || (float) $summary['averageRating'] < 0
                || (float) $summary['averageRating'] > 5) {
                throw new RuntimeException('Google returned an invalid review summary response.');
            }

            $reviews = [];
            $pageToken = null;
            $seenPageTokens = [];
            do {
                $query = ['pageSize' => 50, 'orderBy' => 'updateTime desc'];
                if ($pageToken !== null) {
                    $query['pageToken'] = $pageToken;
                }
                $response = $this->authorizedGet(self::API_BASE.'/'.$locationName.'/reviews', $token, $query);
                $payload = $response->json();
                if (! is_array($payload) || ! is_array($payload['reviews'] ?? null)) {
                    throw new RuntimeException('Google returned an invalid reviews response.');
                }

                foreach ($payload['reviews'] as $review) {
                    $reviewId = $review['reviewId'] ?? basename((string) ($review['name'] ?? ''));
                    $rating = $this->normalizeStarRating($review['starRating'] ?? null);
                    if (! is_string($reviewId) || $reviewId === '' || $rating === null) {
                        continue;
                    }

                    $reviewer = is_array($review['reviewer'] ?? null) ? $review['reviewer'] : [];
                    $reviews[] = [
                        'google_review_id' => $reviewId,
                        'reviewer_name' => isset($reviewer['displayName']) ? mb_substr((string) $reviewer['displayName'], 0, 255) : null,
                        'reviewer_profile_photo_url' => $this->safeGoogleImageUrl($reviewer['profilePhotoUri'] ?? $reviewer['profilePhotoUrl'] ?? null),
                        'rating' => $rating,
                        'comment' => is_string($review['comment'] ?? null) ? $review['comment'] : null,
                        'review_created_at' => $this->googleTimestamp($review['createTime'] ?? null),
                        'review_updated_at' => $this->googleTimestamp($review['updateTime'] ?? null),
                        'google_review_url' => null,
                        'source' => 'Google',
                        'last_synchronized_at' => now(),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ];
                }

                $nextPageToken = $payload['nextPageToken'] ?? null;
                if ($nextPageToken !== null && (isset($seenPageTokens[$nextPageToken]) || ! is_string($nextPageToken))) {
                    throw new RuntimeException('Google returned a repeated pagination token. Sync stopped to avoid an infinite loop.');
                }
                if (is_string($nextPageToken) && $nextPageToken !== '') {
                    $seenPageTokens[$nextPageToken] = true;
                    $pageToken = $nextPageToken;
                } else {
                    $pageToken = null;
                }
            } while ($pageToken !== null);

            DB::transaction(function () use ($reviews, $summary, $integration) {
                foreach (array_chunk($reviews, 250) as $batch) {
                    GoogleReview::upsert(
                        $batch,
                        ['google_review_id'],
                        ['reviewer_name', 'reviewer_profile_photo_url', 'rating', 'comment', 'review_created_at', 'review_updated_at', 'source', 'last_synchronized_at', 'updated_at']
                    );
                }

                $fetchedIds = array_values(array_unique(array_column($reviews, 'google_review_id')));
                if ($fetchedIds !== []) {
                    GoogleReview::query()->whereNotIn('google_review_id', $fetchedIds)->delete();
                } elseif ((int) $summary['reviewCount'] === 0) {
                    GoogleReview::query()->delete();
                }

                $integration->forceFill([
                    'last_synced_at' => now(),
                    'last_sync_status' => 'success',
                    'last_sync_error' => null,
                    'average_rating' => round((float) $summary['averageRating'], 1),
                    'review_count' => (int) $summary['reviewCount'],
                ])->save();
            });

            $this->clearCache();

            Log::info('Google Business Profile reviews synchronized.', [
                'location_id' => config('services.google_business.location_id'),
                'reviews_fetched' => count($reviews),
                'authoritative_review_count' => (int) $summary['reviewCount'],
            ]);

            return count($reviews);
        } catch (Throwable $exception) {
            $integration->forceFill([
                'last_sync_status' => 'error',
                'last_sync_error' => mb_substr($exception->getMessage(), 0, 2000),
            ])->save();
            Log::error('Google Business Profile review synchronization failed.', [
                'location_id' => config('services.google_business.location_id'),
                'exception' => $exception,
            ]);
            throw $exception;
        }
    }

    public function connectionStatus(): array
    {
        $integration = null;
        $connected = false;

        if (GoogleReview::tablesReady()) {
            try {
                $integration = GoogleReviewIntegration::query()->first();
                $connected = (bool) ($integration?->refresh_token);
            } catch (Throwable $exception) {
                Log::warning('Unable to read Google Business Profile integration status.', [
                    'exception' => $exception->getMessage(),
                ]);
                $integration = null;
                $connected = false;
            }
        }

        return [
            'configured' => $this->isConfigured(),
            'connected' => $connected,
            'account_id' => config('services.google_business.account_id'),
            'location_id' => config('services.google_business.location_id'),
            'integration' => $integration,
        ];
    }

    private function normalizeStarRating(mixed $starRating): ?int
    {
        $int = filter_var($starRating, FILTER_VALIDATE_INT);
        if ($int !== false && $int >= 1 && $int <= 5) {
            return (int) $int;
        }

        if (! is_string($starRating)) {
            return null;
        }

        return match (strtoupper(trim($starRating))) {
            'ONE' => 1,
            'TWO' => 2,
            'THREE' => 3,
            'FOUR' => 4,
            'FIVE' => 5,
            default => null,
        };
    }

    private function accessToken(GoogleReviewIntegration $integration): string
    {
        try {
            if ($integration->access_token && $integration->access_token_expires_at?->isAfter(now()->addMinute())) {
                return $integration->access_token;
            }

            $refreshToken = $integration->refresh_token;
        } catch (DecryptException) {
            throw new RuntimeException('Stored Google OAuth token could not be decrypted. Reconnect the Business Profile account.');
        }

        if (! $refreshToken) {
            throw new RuntimeException('Google Business Profile is not connected. Connect the Google account from the admin reviews page.');
        }

        $response = Http::asForm()->acceptJson()->timeout(20)->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google_business.client_id'),
            'client_secret' => config('services.google_business.client_secret'),
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if (! $response->successful() || ! $response->json('access_token')) {
            $integration->forceFill(['access_token' => null, 'access_token_expires_at' => null])->save();
            throw new RuntimeException('Google OAuth token refresh failed (HTTP '.$response->status().'). Reconnect the Business Profile account.');
        }

        $integration->access_token = $response->json('access_token');
        $integration->access_token_expires_at = now()->addSeconds(max(60, (int) $response->json('expires_in', 3600)));
        $integration->save();

        return $integration->access_token;
    }

    private function authorizedGet(string $url, string $token, array $query = []): \Illuminate\Http\Client\Response
    {
        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(25)
            ->retry(2, 500, throw: false)
            ->get($url, $query);

        if (! $response->successful()) {
            $message = $response->json('error.message');
            throw new RuntimeException('Google Business Profile API returned HTTP '.$response->status().($message ? ': '.mb_substr((string) $message, 0, 500) : '.'));
        }

        return $response;
    }

    private function safeGoogleImageUrl(mixed $url): ?string
    {
        if (! is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true)
            && preg_match('/(^|\.)googleusercontent\.com$/', $host) === 1
                ? $url
                : null;
    }

    private function googleTimestamp(mixed $timestamp): ?string
    {
        if (! is_string($timestamp) || $timestamp === '') {
            return null;
        }

        try {
            return Carbon::parse($timestamp)->utc()->format('Y-m-d H:i:s');
        } catch (Throwable) {
            return null;
        }
    }

    private function assertConfigured(): void
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Google Business Profile API is not configured. Set OAuth credentials, redirect URI, and location ID in the environment.');
        }
    }
}
