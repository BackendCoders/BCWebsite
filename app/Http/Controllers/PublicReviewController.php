<?php

namespace App\Http\Controllers;

use App\Models\GoogleReview;
use App\Models\GoogleReviewIntegration;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Throwable;

class PublicReviewController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $rating = (string) $request->query('rating', 'all');
        $integration = null;
        $displayEnabled = true;
        $reviews = new LengthAwarePaginator([], 0, 9, 1, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        if (GoogleReview::tablesReady()) {
            try {
                $integration = GoogleReviewIntegration::query()->first();
                $displayEnabled = $integration?->display_enabled ?? true;

                $query = GoogleReview::query()->orderByDesc('featured')->orderByDesc('review_created_at')->orderByDesc('id');
                if ($search !== '') {
                    $query->where(function ($builder) use ($search) {
                        $builder->where('reviewer_name', 'like', '%'.$search.'%')
                            ->orWhere('comment', 'like', '%'.$search.'%');
                    });
                }
                if (in_array($rating, ['1', '2', '3', '4', '5'], true)) {
                    $query->where('rating', (int) $rating);
                }

                $reviews = $displayEnabled
                    ? $query->paginate(9)->withQueryString()
                    : GoogleReview::query()->whereRaw('1 = 0')->paginate(9);
            } catch (Throwable $exception) {
                Log::warning('Public Google reviews query failed; rendering fallback state.', [
                    'exception' => $exception->getMessage(),
                ]);
                $integration = null;
                $displayEnabled = true;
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
            'search' => $search,
            'rating' => $rating,
            'page' => $page,
            'integration' => $integration,
            'displayEnabled' => $displayEnabled,
            'reviewUrl' => config('services.google_business.review_url'),
            'reviewsUrl' => config('services.google_business.reviews_url') ?: config('services.google_business.maps_cid_url'),
        ]);
    }
}
