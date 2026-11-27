<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use App\Services\VisitorTrackingService;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackSiteVisit
{
    public function __construct(private readonly VisitorTrackingService $tracking)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET')
            || $request->expectsJson()
            || $request->ajax()
            || $request->user()
            || $response->getStatusCode() < 200
            || $response->getStatusCode() >= 300
            || ! str_starts_with(strtolower((string) $response->headers->get('Content-Type')), 'text/html')) {
            return $response;
        }

        $context = $this->tracking->context($request);
        $visitorId = $context['visitor_id'] ?? null;

        if (! is_string($visitorId) || $visitorId === '') {
            return $response;
        }

        $path = '/'.ltrim($request->path(), '/');
        $bucketSeconds = config('tracking.visit_deduplication_minutes', 30) * 60;
        $bucket = intdiv(now()->timestamp, max(60, $bucketSeconds));
        $visitKey = hash('sha256', $visitorId."\0".$path."\0".$bucket);

        $payload = [
            'visit_key' => $visitKey,
            'visitor_id' => mb_substr($visitorId, 0, 64),
            'ip_address' => isset($context['ip_address']) ? mb_substr((string) $context['ip_address'], 0, 45) : null,
            'path' => mb_substr($path, 0, 1024),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        try {
            SiteVisit::query()->insertOrIgnore($payload);
        } catch (QueryException $exception) {
            if ($this->ensureTableExists()) {
                try {
                    SiteVisit::query()->insertOrIgnore($payload);
                    return $response;
                } catch (Throwable $retryException) {
                    $exception = $retryException;
                }
            }

            Log::warning('Page visit tracking failed; the page response was returned normally.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);
        } catch (Throwable $exception) {
            Log::warning('Page visit tracking failed; the page response was returned normally.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);
        }

        return $response;
    }

    protected function ensureTableExists(): bool
    {
        try {
            if (Schema::hasTable('site_visits')) {
                return true;
            }

            Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_10_05_000000_create_site_visits_table.php',
                '--force' => true,
            ]);

            return Schema::hasTable('site_visits');
        } catch (Throwable $e) {
            Log::error('Auto-migration for site_visits failed: '.$e->getMessage());
            return false;
        }
    }
}
