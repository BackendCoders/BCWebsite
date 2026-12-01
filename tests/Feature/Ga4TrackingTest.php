<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Ga4TrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_loads_ga4_immediately_without_duplicate_config(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();
        $this->assertStringContainsString('https://www.googletagmanager.com/gtag/js?id=G-T5Y8JWD332', $html);
        $this->assertStringContainsString('window.bciTrackEvent', $html);
        $this->assertEquals(1, substr_count($html, 'https://www.googletagmanager.com/gtag/js?id=G-T5Y8JWD332'));
        $this->assertEquals(1, substr_count($html, 'window.gtag(\'config\', "G-T5Y8JWD332"'));
    }

    public function test_contact_page_renders_validated_ga4_tracking(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);

        $html = $response->getContent();
        $this->assertStringContainsString('https://www.googletagmanager.com/gtag/js?id=G-T5Y8JWD332', $html);
        $this->assertStringContainsString('normalized.toLowerCase() === \'undefined\'', $html);
    }
}
