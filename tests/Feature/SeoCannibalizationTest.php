<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoCannibalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_web_app_blog_targets_informational_intent_and_links_to_service_page(): void
    {
        $slug = 'custom-web-application-development-company-in-india-build-smarter-software-for-business-growth';

        Blog::updateOrCreate(['slug' => $slug], [
            'title' => 'Custom Web Application Development Company in India – Build Smarter Software for Business Growth',
            'meta_title' => 'Custom Web Application Development Company in India',
            'meta_description' => 'Planning a custom web app? Look for a custom web application development company in India.',
            'content' => '<h2>Custom Web Application Development Company in India – Tailored Solutions That Scale With Your Business</h2><p>If you are searching for a custom web application development company in India, learn how workflows scale.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        // Run the targeted SEO migration
        $migration = require database_path('migrations/2026_12_01_000000_update_custom_web_app_blog_seo_intent.php');
        $migration->up();

        $blog = Blog::where('slug', $slug)->firstOrFail();

        $this->assertEquals('Custom Web Application Development: Features, Benefits and How It Works', $blog->title);
        $this->assertStringNotContainsStringIgnoringCase('company', $blog->title);
        $this->assertStringNotContainsStringIgnoringCase('company', (string) $blog->meta_title);
        $this->assertStringContainsString('/page/custom-web-applications', (string) $blog->content);

        $blogResponse = $this->get('/blog/' . $slug);
        $blogResponse->assertStatus(200);
        $blogResponse->assertSee('Custom Web Application Development: Features, Benefits and How It Works');
        $blogResponse->assertSee('/page/custom-web-applications');

        $serviceResponse = $this->get('/page/custom-web-applications');
        $serviceResponse->assertStatus(200);
        $serviceResponse->assertSee('Custom Web Application Development Company in Kanpur | Backend Coders India');
        $serviceResponse->assertSee('<link rel="canonical" href="https://backendcodersindia.com/page/custom-web-applications">', false);
    }
}
