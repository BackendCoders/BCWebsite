<?php

namespace App\Http\Controllers;

use App\Models\GoogleReview;
use App\Models\GoogleReviewIntegration;
use App\Services\GoogleBusinessReviewsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class GoogleReviewAdminController extends Controller
{
    public function connect(GoogleBusinessReviewsService $reviews)
    {
        if (! $reviews->isConfigured()) {
            return back()->with('error', 'Set the Google Business OAuth credentials, redirect URI, and location ID before connecting.');
        }

        $state = Str::random(48);
        session(['google_business_oauth_state' => $state]);

        return redirect()->away($reviews->oauthAuthorizationUrl($state));
    }

    public function callback(Request $request, GoogleBusinessReviewsService $reviews)
    {
        $expectedState = (string) session()->pull('google_business_oauth_state');
        $receivedState = (string) $request->query('state', '');

        if ($expectedState === '' || $receivedState === '' || ! hash_equals($expectedState, $receivedState)) {
            return redirect()->route('reviews.index')->with('error', 'Google connection could not be verified. Please start the connection again.');
        }

        if ($request->filled('error')) {
            return redirect()->route('reviews.index')->with('error', 'Google did not authorize this connection.');
        }

        if (! $request->filled('code')) {
            return redirect()->route('reviews.index')->with('error', 'Google did not return an authorization code.');
        }

        try {
            $reviews->connectWithAuthorizationCode((string) $request->query('code'));

            return redirect()->route('reviews.index')->with('success', 'Google Business Profile connected. Run Sync Now to retrieve current reviews.');
        } catch (Throwable $exception) {
            Log::warning('Google Business Profile OAuth connection failed.', ['exception' => $exception]);

            return redirect()->route('reviews.index')->with('error', 'Google connection failed. Check the OAuth client, redirect URI, and API access, then try again.');
        }
    }

    public function sync(GoogleBusinessReviewsService $reviews)
    {
        try {
            $count = $reviews->sync();

            return back()->with('success', "Google review sync completed. {$count} review records were synchronized.");
        } catch (Throwable $exception) {
            Log::warning('Manual Google review sync failed.', ['exception' => $exception]);

            return back()->with('error', 'Google review sync failed. See the sync status below and the application log for details.');
        }
    }

    public function updateDisplay(Request $request, GoogleBusinessReviewsService $reviews)
    {
        if (! GoogleReview::tablesReady()) {
            return back()->with('error', 'Google Reviews database tables are not migrated yet. Run php artisan migrate first.');
        }

        $validated = $request->validate(['display_enabled' => ['required', 'boolean']]);
        GoogleReviewIntegration::firstOrCreate([])->update(['display_enabled' => (bool) $validated['display_enabled']]);
        $reviews->clearCache();

        return back()->with('success', 'Public Google review display setting updated.');
    }

    public function updateFeatured(Request $request, GoogleReview $review, GoogleBusinessReviewsService $reviews)
    {
        $validated = $request->validate(['featured' => ['required', 'boolean']]);
        $review->update(['featured' => (bool) $validated['featured']]);
        $reviews->clearCache();

        return back()->with('success', 'Featured review setting updated. The original review content was not changed.');
    }
}
