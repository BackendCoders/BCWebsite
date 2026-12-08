<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchemaParityTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_app_development_shows_offer_price_matching_schema(): void
    {
        Page::create([
            'title' => 'Mobile App Development Company in Kanpur',
            'slug' => 'mobile-app-development',
            'is_index' => 1,
        ]);

        $response = $this->get('/page/mobile-app-development');

        $response->assertOk()
            ->assertSee('From ₹19,999')
            ->assertSee('"price": "19999"', false);
    }

    public function test_seo_faq_schema_matches_visible_question_wording(): void
    {
        $response = $this->get('/page/seo-services');

        $response->assertOk();
        $html = $response->getContent();

        $this->assertStringContainsString(
            '"name": "How long does it take before we see organic search improvements?"',
            $html
        );
        $this->assertStringContainsString(
            'How long does it take before we see organic search improvements?</h3>',
            $html
        );
        $this->assertStringNotContainsString(
            '"name": "How long does SEO take to show results?"',
            $html
        );
    }
}
