<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteDevelopmentSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_post_is_repositioned_to_informational_intent_and_links_to_service_page(): void
    {
        $category = \App\Models\Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

        \App\Models\Blog::create([
            'category_id' => $category->id,
            'title' => 'How to Choose a Web Development Company in Kanpur: 10-Point Checklist',
            'slug' => 'how-to-choose-a-website-development-company',
            'content' => '<p>Checklist details.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_07_000002_reposition_website_developer_blog_and_kanpur_service_seo.php');
        $migration->up();

        $response = $this->get('/blog/how-to-choose-a-website-development-company');

        $response->assertOk()
            ->assertSee('<title>How to Choose a Website Developer: A 10-Point Checklist | Backend Coders India</title>', false)
            ->assertSee('How to Choose a Website Developer: A 10-Point Checklist')
            ->assertSee('https://backendcodersindia.com/page/website-design-development', false)
            ->assertSee('website development company in Kanpur')
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/blog/how-to-choose-a-website-development-company">', false);
    }

    public function test_service_page_targets_commercial_keyword_and_old_kanpur_urls_redirect_301(): void
    {
        Page::create([
            'title' => 'Website Design and Development Company in Kanpur',
            'slug' => 'website-design-development',
            'is_index' => 1,
        ]);

        $response = $this->get('/page/website-design-development');
        $response->assertOk()
            ->assertSee('<title>Website Design and Development Company in Kanpur | Backend Coders India</title>', false)
            ->assertSee('Website Design and Development Company in Kanpur')
            ->assertSee('Looking for a website development company in Kanpur? Backend Coders India builds professional, responsive and SEO-friendly business websites tailored to your requirements.', false)
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/page/website-design-development">', false);

        $html = $response->getContent();
        preg_match_all('/<h1\b[^>]*>/i', $html, $h1Matches);
        $this->assertCount(1, $h1Matches[0]);

        $this->get('/page/website-development-company-kanpur')
            ->assertStatus(301)
            ->assertRedirect('https://backendcodersindia.com/page/website-design-development');

        $this->get('/page/website-development-company-in-kanpur')
            ->assertStatus(301)
            ->assertRedirect('https://backendcodersindia.com/page/website-design-development');
    }

    public function test_sitemap_contains_service_page_and_excludes_old_kanpur_slugs(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('https://backendcodersindia.com/page/website-design-development', false)
            ->assertDontSee('website-development-company-kanpur', false)
            ->assertDontSee('website-development-company-in-kanpur', false);
    }
}
