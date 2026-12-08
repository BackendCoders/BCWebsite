<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoCanonicalRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_seo_redirects_301_in_one_hop_to_page_seo_services(): void
    {
        $this->get('/seo')
            ->assertStatus(301)
            ->assertRedirect('https://backendcodersindia.com/page/seo-services');

        $this->get('/seo?utm_source=google')
            ->assertStatus(301)
            ->assertRedirect('https://backendcodersindia.com/page/seo-services?utm_source=google');

        $this->get('/page/seo')
            ->assertStatus(301)
            ->assertRedirect('https://backendcodersindia.com/page/seo-services');
    }

    public function test_page_seo_services_returns_200_with_single_self_canonical_and_sitemap(): void
    {
        $response = $this->get('/page/seo-services');

        $response->assertOk()
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/page/seo-services">', false)
            ->assertSee('https://backendcodersindia.com/page/seo-services#service', false)
            ->assertSee('index, follow', false);

        $this->assertSame(1, substr_count($response->getContent(), 'rel="canonical"'));

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>https://backendcodersindia.com/page/seo-services</loc>', false)
            ->assertDontSee('<loc>https://backendcodersindia.com/seo</loc>', false);
    }
}
