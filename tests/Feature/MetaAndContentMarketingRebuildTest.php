<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MetaAndContentMarketingRebuildTest extends TestCase
{
    use RefreshDatabase;

    public function test_meta_ads_page_renders_full_rebuilt_sections_schemas_and_faqs(): void
    {
        $response = $this->get('/page/meta-ads');
        $response->assertStatus(200);

        $html = $response->getContent();
        $this->assertEquals(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('Meta Ads Management Services', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://backendcodersindia.com/page/meta-ads">', $html);
        $this->assertStringContainsString('"@type": "Service"', $html);
        $this->assertStringContainsString('"@type": "FAQPage"', $html);
        $this->assertStringContainsString('What are Meta Ads and how do they work?', $html);
        $this->assertStringContainsString('Request a Custom Quote', $html);
        $this->assertStringContainsString('Get a Meta Ads Strategy for Your Business', $html);
    }

    public function test_content_marketing_page_renders_full_rebuilt_sections_schemas_and_faqs(): void
    {
        $response = $this->get('/page/content-marketing');
        $response->assertStatus(200);

        $html = $response->getContent();
        $this->assertEquals(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('Content Marketing Services', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://backendcodersindia.com/page/content-marketing">', $html);
        $this->assertStringContainsString('"@type": "Service"', $html);
        $this->assertStringContainsString('"@type": "FAQPage"', $html);
        $this->assertStringContainsString('What are content marketing services?', $html);
        $this->assertStringContainsString('Request a Custom Quote', $html);
        $this->assertStringContainsString('Build a Content Strategy for Your Business', $html);
    }
}
