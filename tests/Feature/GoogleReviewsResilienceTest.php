<?php

namespace Tests\Feature;

use App\Models\GoogleReview;
use App\Models\GoogleReviewIntegration;
use App\Models\User;
use App\Services\GoogleBusinessReviewsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class GoogleReviewsResilienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_review_and_admin_pages_return_200_even_if_google_review_tables_are_missing(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Schema::dropIfExists('google_reviews');
        Schema::dropIfExists('google_review_integrations');

        $this->get('/')->assertStatus(200);
        $reviewsPage = $this->get('/reviews');
        $reviewsPage->assertStatus(200)
            ->assertSee('Alisha Sonker', false)
            ->assertSee('JAYA GUPTA', false)
            ->assertSee('Daryl H', false)
            ->assertSee('Minwoon Jung', false)
            ->assertSee('Peter Farrell', false)
            ->assertSee('Veera Linga', false)
            ->assertSee('vishwanath pratap singh Yadav', false);

        // No duplicate Sahil Soni or Kajal Kumari entries on the page
        $this->assertSame(1, substr_count($reviewsPage->getContent(), '>Sahil Soni</h3>'));
        $this->assertSame(1, substr_count($reviewsPage->getContent(), '>Kajal Kumari</h3>'));

        $this->get('/reviews?platform=Upwork')
            ->assertStatus(200)
            ->assertSee('Minwoon Jung', false)
            ->assertDontSee('Alisha Sonker', false);

        $this->get('/review')->assertStatus(301);

        $this->actingAs($admin)->get('/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get(route('reviews.index'))->assertStatus(200);
    }

    public function test_cached_reviews_handle_null_fields_and_lengthy_comments_on_public_review_page(): void
    {
        GoogleReviewIntegration::create([
            'display_enabled' => true,
            'average_rating' => 4.9,
            'review_count' => 2,
            'last_synced_at' => now(),
            'last_sync_status' => 'success',
        ]);

        GoogleReview::create([
            'google_review_id' => 'rev-1',
            'reviewer_name' => null,
            'reviewer_profile_photo_url' => null,
            'rating' => 5,
            'comment' => null,
            'review_created_at' => now()->subDay(),
        ]);

        GoogleReview::create([
            'google_review_id' => 'rev-2',
            'reviewer_name' => 'Aarav Sharma',
            'reviewer_profile_photo_url' => null,
            'rating' => 5,
            'comment' => str_repeat('Very reliable Laravel engineering team. ', 12),
            'review_created_at' => now(),
            'featured' => true,
        ]);

        $response = $this->get('/reviews');
        $response->assertStatus(200);
        $response->assertSee('Anonymous Google reviewer', false);
        $response->assertSee('This reviewer left a star rating without written comments.', false);
        $response->assertSee('Aarav Sharma', false);
        $response->assertSee('Featured review', false);
    }

    public function test_sync_handles_api_failure_gracefully_and_preserves_cached_reviews(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        config()->set('services.google_business.client_id', 'client-id');
        config()->set('services.google_business.client_secret', 'client-secret');
        config()->set('services.google_business.redirect_uri', 'https://backendcodersindia.com/admin/google-reviews/callback');
        config()->set('services.google_business.location_id', '123456789');

        GoogleReviewIntegration::create([
            'refresh_token' => 'valid-refresh-token',
            'access_token' => 'valid-access-token',
            'access_token_expires_at' => now()->addHour(),
            'display_enabled' => true,
        ]);

        GoogleReview::create([
            'google_review_id' => 'cached-1',
            'reviewer_name' => 'Existing Client',
            'rating' => 5,
            'comment' => 'Great work.',
        ]);

        Http::fake([
            'businessprofilereviews.googleapis.com/*' => Http::response(['error' => ['message' => 'API unavailable']], 503),
        ]);

        $response = $this->actingAs($admin)->post(route('google-reviews.sync'));
        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('google_reviews', ['google_review_id' => 'cached-1']);
        $this->get('/reviews')->assertStatus(200)->assertSee('Existing Client', false);
    }

    public function test_sync_upserts_reviews_with_numeric_and_enum_star_ratings(): void
    {
        config()->set('services.google_business.client_id', 'client-id');
        config()->set('services.google_business.client_secret', 'client-secret');
        config()->set('services.google_business.redirect_uri', 'https://backendcodersindia.com/admin/google-reviews/callback');
        config()->set('services.google_business.location_id', '123456789');

        GoogleReviewIntegration::create([
            'refresh_token' => 'valid-refresh-token',
            'access_token' => 'valid-access-token',
            'access_token_expires_at' => now()->addHour(),
            'display_enabled' => true,
        ]);

        Http::fake([
            'https://businessprofilereviews.googleapis.com/v1alpha/locations/123456789/reviewSummary*' => Http::response([
                'reviewCount' => 2,
                'averageRating' => 4.5,
            ], 200),
            'https://businessprofilereviews.googleapis.com/v1alpha/locations/123456789/reviews*' => Http::response([
                'reviews' => [
                    [
                        'reviewId' => 'g-1',
                        'starRating' => 'FIVE',
                        'comment' => 'Excellent team.',
                        'reviewer' => ['displayName' => 'Priya Singh'],
                    ],
                    [
                        'reviewId' => 'g-2',
                        'starRating' => 4,
                        'comment' => null,
                        'reviewer' => ['displayName' => null],
                    ],
                ],
            ], 200),
        ]);

        $count = app(GoogleBusinessReviewsService::class)->sync();

        $this->assertSame(2, $count);
        $this->assertDatabaseHas('google_reviews', ['google_review_id' => 'g-1', 'rating' => 5]);
        $this->assertDatabaseHas('google_reviews', ['google_review_id' => 'g-2', 'rating' => 4]);
    }

    public function test_homepage_displays_cached_google_reviews_and_respects_display_toggle(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $integration = GoogleReviewIntegration::create([
            'display_enabled' => true,
            'average_rating' => 4.8,
            'review_count' => 19,
            'last_synced_at' => now(),
            'last_sync_status' => 'success',
        ]);

        GoogleReview::create([
            'google_review_id' => 'home-1',
            'reviewer_name' => 'Rohan Verma',
            'rating' => 5,
            'comment' => 'Delivered our custom software ahead of schedule.',
            'review_created_at' => now(),
        ]);

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('id="google-reviews"', false);
        $home->assertSee('4.8', false);
        $home->assertSee('Based on 19 Google reviews', false);
        $home->assertSee('Rohan Verma', false);
        $home->assertSee('View All Google Reviews', false);
        $home->assertSee('Write a Google Review', false);
        $home->assertDontSee('"@type": "AggregateRating"', false);

        // Admin disables display -> cache clears and homepage hides section
        $this->actingAs($admin)->patch(route('google-reviews.display'), ['display_enabled' => '0'])
            ->assertRedirect();

        $this->get('/')->assertStatus(200)->assertDontSee('id="google-reviews"', false);
    }

    public function test_review_page_displays_all_synced_reviews_with_rating_breakdown_and_show_all_controls(): void
    {
        GoogleReviewIntegration::create([
            'display_enabled' => true,
            'average_rating' => 4.8,
            'review_count' => 12,
            'last_synced_at' => now(),
            'last_sync_status' => 'success',
        ]);

        for ($i = 1; $i <= 12; $i++) {
            GoogleReview::create([
                'google_review_id' => 'all-rev-'.$i,
                'reviewer_name' => 'Reviewer '.$i,
                'rating' => $i === 12 ? 4 : 5,
                'comment' => 'Verified review comment '.$i,
                'review_created_at' => now()->subDays($i),
            ]);
        }

        $response = $this->get('/reviews?sort=newest');
        $response->assertStatus(200);
        $response->assertSee('Reviewer 1', false);
        $response->assertSee('Reviewer 12', false);
        $response->assertSee('Show All (12)', false);
        $response->assertSee('Load More Reviews', false);
        $response->assertSee('5★', false);
    }
}
