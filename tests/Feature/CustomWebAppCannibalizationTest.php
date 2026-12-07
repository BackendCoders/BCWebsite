<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomWebAppCannibalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_web_app_blog_targets_informational_intent_and_links_to_service_page(): void
    {
        $response = $this->get('/blog/custom-web-application-development-company-in-india-build-smarter-software-for-business-growth');

        $response->assertOk()
            ->assertSee('<title>Custom Web Application Development: Process, Cost and Timeline</title>', false)
            ->assertSee('Custom Web Application Development: Process, Cost and Timeline')
            ->assertSee('Cost Factors in Custom Web Application Development')
            ->assertSee('Estimated Project Timelines by Scope')
            ->assertSee('https://backendcodersindia.com/page/custom-web-applications', false)
            ->assertSee('custom web application development company')
            ->assertSee('"@type": "BlogPosting"', false)
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/blog/custom-web-application-development-company-in-india-build-smarter-software-for-business-growth">', false);
    }

    public function test_custom_web_applications_service_page_targets_commercial_intent(): void
    {
        Page::create([
            'title' => 'Custom Web Application Development Company in Kanpur',
            'slug' => 'custom-web-applications',
            'is_index' => 1,
        ]);

        $response = $this->get('/page/custom-web-applications');

        $response->assertOk()
            ->assertSee('<title>Custom Web Application Development Company in Kanpur | Backend Coders India</title>', false)
            ->assertSee('Custom Web Application Development Company in Kanpur')
            ->assertSee('"@type": "Service"', false)
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/page/custom-web-applications">', false);
    }
}
