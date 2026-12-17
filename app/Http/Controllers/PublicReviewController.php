<?php

namespace App\Http\Controllers;

use App\Models\GoogleReview;
use App\Models\GoogleReviewIntegration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class PublicReviewController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $rating = (string) $request->query('rating', 'all');
        $platform = (string) $request->query('platform', 'all');
        $sort = (string) $request->query('sort', 'newest');
        $integration = null;
        $displayEnabled = true;
        $reviews = collect();
        $ratingBreakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $storedTotalCount = 0;

        if (GoogleReview::tablesReady()) {
            try {
                $integration = GoogleReviewIntegration::query()->first();
                $displayEnabled = $integration?->display_enabled ?? true;

                if ($displayEnabled && in_array($platform, ['all', 'Google'], true)) {
                    $counts = GoogleReview::query()
                        ->selectRaw('rating, COUNT(*) as total')
                        ->groupBy('rating')
                        ->pluck('total', 'rating');

                    foreach ([5, 4, 3, 2, 1] as $star) {
                        $ratingBreakdown[$star] = (int) ($counts[$star] ?? 0);
                        $storedTotalCount += $ratingBreakdown[$star];
                    }

                    $query = GoogleReview::query();
                    if ($search !== '') {
                        $query->where(function ($builder) use ($search) {
                            $builder->where('reviewer_name', 'like', '%'.$search.'%')
                                ->orWhere('comment', 'like', '%'.$search.'%');
                        });
                    }
                    if (in_array($rating, ['1', '2', '3', '4', '5'], true)) {
                        $query->where('rating', (int) $rating);
                    }

                    match ($sort) {
                        'featured' => $query->orderByDesc('featured')->orderByDesc('review_created_at')->orderByDesc('id'),
                        'highest' => $query->orderByDesc('rating')->orderByDesc('review_created_at')->orderByDesc('id'),
                        'lowest' => $query->orderBy('rating')->orderByDesc('review_created_at')->orderByDesc('id'),
                        default => $query->orderByDesc('review_created_at')->orderByDesc('id'),
                    };

                    $reviews = $query->get();
                }
            } catch (Throwable $exception) {
                Log::warning('Public Google reviews query failed; rendering fallback state.', [
                    'exception' => $exception->getMessage(),
                ]);
                $integration = null;
                $displayEnabled = true;
                $reviews = collect();
            }
        }

        $syncedGoogleNames = $reviews
            ->pluck('reviewer_name')
            ->filter()
            ->map(fn ($name) => strtolower(trim((string) $name)))
            ->unique()
            ->all();

        $staticTestimonials = collect(config('reviews.testimonials', []))
            ->unique(fn (array $item) => strtolower(trim((string) ($item['platform'] ?? ''))).'|'.strtolower(trim((string) ($item['reviewer_name'] ?? ''))))
            ->reject(function (array $item) use ($syncedGoogleNames): bool {
                return strcasecmp((string) ($item['platform'] ?? ''), 'Google') === 0
                    && in_array(strtolower(trim((string) ($item['reviewer_name'] ?? ''))), $syncedGoogleNames, true);
            })
            ->filter(function (array $item) use ($search, $rating, $platform): bool {
                if ($platform !== 'all' && strcasecmp((string) ($item['platform'] ?? ''), $platform) !== 0) {
                    return false;
                }
                if (in_array($rating, ['1', '2', '3', '4', '5'], true) && (int) ($item['rating'] ?? 0) !== (int) $rating) {
                    return false;
                }
                if ($search !== '') {
                    $haystack = strtolower(($item['reviewer_name'] ?? '').' '.($item['comment'] ?? '').' '.($item['country'] ?? ''));

                    return str_contains($haystack, strtolower($search));
                }

                return true;
            });

        $staticTestimonials = match ($sort) {
            'highest' => $staticTestimonials->sortByDesc('rating')->values(),
            'lowest' => $staticTestimonials->sortBy('rating')->values(),
            default => $staticTestimonials->sortByDesc('timestamp')->values(),
        };

        $page = (object) [
            'title' => 'Client Testimonials & Google Reviews | Backend Coders India',
            'meta_title' => 'Client Testimonials & Google Reviews | Backend Coders India',
            'meta_description' => 'Read verified client testimonials and Google Business Profile reviews for Backend Coders India.',
            'canonical_url' => route('frontend.reviews'),
            'is_index' => true,
        ];

        return view('frontend.review', [
            'reviews' => $reviews,
            'staticTestimonials' => $staticTestimonials,
            'ratingBreakdown' => $ratingBreakdown,
            'storedTotalCount' => $storedTotalCount,
            'search' => $search,
            'rating' => $rating,
            'platform' => $platform,
            'sort' => $sort,
            'page' => $page,
            'integration' => $integration,
            'displayEnabled' => $displayEnabled,
            'reviewUrl' => config('services.google_business.review_url'),
            'reviewsUrl' => config('services.google_business.reviews_url') ?: config('services.google_business.maps_cid_url'),
        ]);
    }
}
