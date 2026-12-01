<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteDesignPricingTest extends TestCase
{
    use RefreshDatabase;

    public function test_website_design_page_displays_starting_price_packages_link_and_updated_faq(): void
    {
        $response = $this->get('/page/website-design-development');
        $response->assertStatus(200);

        $response->assertSee('From ₹7,999');
        $response->assertSee('View Website Development Packages');
        $response->assertSee(route('frontend.packages'), false);
        $response->assertSee('Website banane mein kitna kharcha aata hai?');
        $response->assertSee('Hamare available packages ₹7,999, ₹15,999 aur ₹24,999+ hain.');
        $response->assertSee('<link rel="canonical" href="https://backendcodersindia.com/page/website-design-development">', false);
    }
}
