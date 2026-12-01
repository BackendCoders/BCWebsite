<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KanpurSeoStrategyTest extends TestCase
{
    use RefreshDatabase;

    public function test_seo_service_page_and_internal_linking_sources(): void
    {
        $seoResponse = $this->get('/seo');
        $seoResponse->assertStatus(200);
        $seoResponse->assertSee('<title>SEO Company in Kanpur | SEO Services in Kanpur – Backend Coders India</title>', false);
        $seoResponse->assertSee('<link rel="canonical" href="https://backendcodersindia.com/seo">', false);
        $seoResponse->assertSee('"@type": "Service"', false);

        $dmaResponse = $this->get('/digital-marketing-agency-kanpur');
        $dmaResponse->assertStatus(200);
        $dmaResponse->assertSee('Explore Professional SEO Services in Kanpur');
        $dmaResponse->assertSee(route('frontend.seo'), false);

        $localSeoResponse = $this->get('/page/local-seo');
        $localSeoResponse->assertStatus(200);
        $localSeoResponse->assertSee('SEO Services in Kanpur');
        $localSeoResponse->assertSee(route('frontend.seo'), false);
    }

    public function test_seo_blog_migration_adds_contextual_links_without_duplicates(): void
    {
        $slug = 'how-seo-services-in-kanpur-help-businesses-grow-online';
        Blog::updateOrCreate(['slug' => $slug], [
            'title' => 'How SEO Services in Kanpur Help Businesses Grow Online',
            'content' => '<p>Local search visibility helps Kanpur businesses attract qualified leads.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_01_000001_add_contextual_seo_links_to_seo_blogs.php');
        $migration->up();
        $migration->up(); // Idempotency check

        $blog = Blog::where('slug', $slug)->firstOrFail();
        $this->assertEquals(1, substr_count((string) $blog->content, 'href="/seo"'));
    }

    public function test_admin_can_record_google_review_invitation_for_contact(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $contact = Contact::create([
            'first_name' => 'Aarav',
            'last_name' => 'Sharma',
            'email' => 'aarav@example.com',
            'phone' => '9876543210',
            'message' => 'Interested in monthly SEO services in Kanpur.',
        ]);

        $showResponse = $this->actingAs($admin)->get(route('contacts.show', $contact));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('https://g.page/r/CV9oD5gxne7gEBM/review', false);
        $showResponse->assertSee('Mark Review Requested');

        $this->actingAs($admin)->post(route('contacts.review-requested', $contact))
            ->assertRedirect();

        $contact->refresh();
        $this->assertNotNull($contact->review_requested_at);
    }
}
