<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqConsolidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_hidden_faq_url_permanently_redirects_to_faq(): void
    {
        $this->get('/page/faqs-backend-coders-india')
            ->assertStatus(301)
            ->assertRedirect(route('frontend.faq'));
    }

    public function test_faq_page_renders_categories_h1_schema_and_internal_links(): void
    {
        $response = $this->get('/faq');

        $response->assertOk()
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/faq">', false)
            ->assertSee('General Questions')
            ->assertSee('Website, Software &amp; App Development', false)
            ->assertSee('Project Cost &amp; Timeline', false)
            ->assertSee('Support &amp; SEO', false)
            ->assertSee('"@type": "FAQPage"', false)
            ->assertSee('https://backendcodersindia.com/page/website-design-development', false)
            ->assertSee('https://backendcodersindia.com/page/custom-web-applications', false)
            ->assertSee('https://backendcodersindia.com/page/mobile-app-development', false)
            ->assertSee('https://backendcodersindia.com/page/ecommerce-development', false)
            ->assertSee('https://backendcodersindia.com/page/erp-pos-software', false)
            ->assertSee('https://backendcodersindia.com/contact', false);

        $html = $response->getContent();
        preg_match_all('/<h1\b[^>]*>/i', $html, $h1Matches);
        $this->assertCount(1, $h1Matches[0]);
    }

    public function test_sitemap_includes_faq_and_excludes_hidden_faq_url(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk()
            ->assertSee('https://backendcodersindia.com/faq', false)
            ->assertDontSee('faqs-backend-coders-india', false);
    }
}
