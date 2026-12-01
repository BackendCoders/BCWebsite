<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_hidden_faq_page_permanently_redirects_to_main_faq(): void
    {
        $response = $this->get('/page/faqs-backend-coders-india');

        $response->assertStatus(301);
        $response->assertRedirect(route('frontend.faq'));
    }

    public function test_main_faq_page_returns_200_with_canonical_and_faq_schema(): void
    {
        $response = $this->get('/faq');

        $response->assertStatus(200);
        $response->assertSee('<link rel="canonical" href="https://backendcodersindia.com/faq">', false);
        $response->assertSee('"@type": "FAQPage"', false);
        $response->assertSee('Where is your office, and can I visit?');
    }

    public function test_sitemap_includes_main_faq_and_excludes_hidden_faq(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertSee('/faq</loc>', false);
        $response->assertDontSee('faqs-backend-coders-india');
    }
}
