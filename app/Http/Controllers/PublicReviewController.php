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
        $sort = (string) $request->query('sort', 'featured');
        $integration = null;
        $displayEnabled = true;
        $reviews = collect();
        $ratingBreakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $storedTotalCount = 0;

        if (GoogleReview::tablesReady()) {
            try {
                $integration = GoogleReviewIntegration::query()->first();
                $displayEnabled = $integration?->display_enabled ?? true;

                if ($displayEnabled) {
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
                        'newest' => $query->orderByDesc('review_created_at')->orderByDesc('id'),
                        'highest' => $query->orderByDesc('rating')->orderByDesc('review_created_at')->orderByDesc('id'),
                        'lowest' => $query->orderBy('rating')->orderByDesc('review_created_at')->orderByDesc('id'),
                        default => $query->orderByDesc('featured')->orderByDesc('review_created_at')->orderByDesc('id'),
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

        $page = (object) [
            'title' => 'Google Reviews | Backend Coders India',
            'meta_title' => 'Google Reviews | Backend Coders India',
            'meta_description' => 'Read customer reviews fetched from Backend Coders India’s verified Google Business Profile.',
            'canonical_url' => route('frontend.review'),
            'is_index' => true,
        ];

        return view('frontend.review', [
            'reviews' => $reviews,
            'ratingBreakdown' => $ratingBreakdown,
            'storedTotalCount' => $storedTotalCount,
            'search' => $search,
            'rating' => $rating,
            'sort' => $sort,
            'page' => $page,
            'integration' => $integration,
            'displayEnabled' => $displayEnabled,
            'reviewUrl' => config('services.google_business.review_url'),
            'reviewsUrl' => config('services.google_business.reviews_url') ?: config('services.google_business.maps_cid_url'),
        ]);
    }
}
