<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageTitleTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_single_brand_first_title_and_preserves_canonical(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        $html = $response->getContent();
        preg_match_all('/<title[^>]*>(.*?)<\/title>/is', $html, $matches);

        $this->assertCount(1, $matches[0]);
        $this->assertSame(
            'Backend Coders India | Websites, Software &amp; Digital Marketing in Kanpur',
            trim($matches[1][0])
        );
        $this->assertStringContainsString(
            '<link rel="canonical" href="https://backendcodersindia.com/">',
            $html
        );
    }

    public function test_other_page_titles_remain_unchanged(): void
    {
        $response = $this->get('/packages');

        $response->assertOk();
        $this->assertStringNotContainsString(
            'Backend Coders India | Websites, Software &amp; Digital Marketing in Kanpur',
            $response->getContent()
        );
    }
}
