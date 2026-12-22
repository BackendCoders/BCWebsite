<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogReadabilityAndClosingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_seven_blogs_receive_topic_specific_closings_and_verified_ctas(): void
    {
        $seeds = [
            'website-development-cost-india-2026' => '<p>The wide price range reflects the difference between a template-based WordPress site (lower end) and a fully custom designed WordPress build with page builder layouts, custom post types, and advanced functionality (upper end). Watch for up time.</p>',
            'what-is-erp-software-and-does-your-business-need-it' => '<p>ERP overview.</p><h2>Final Thoughts</h2><p>Generic ending.</p>',
            'seo-vs-google-ads-which-is-better-for-your-business-in-india' => '<p>SEO vs Ads overview.</p><p>Final Thoughts</p><p>Generic ending.</p>',
            'what-is-local-seo-and-why-every-kanpur-business' => '<p>Local SEO overview.</p><p>If you want to improve your local search presence, generic link.</p>',
            'custom-software-vs-off-the-shelf-which-is-better-for-your-business' => '<p>Custom software overview.</p><p>Before making a decision, compare the full five-year cost and thinkabout it.</p>',
            'mobile-app-development-cost-india' => '<p>Costs range from ₹50,000 to₹30,00,000 with media upload andstreaming, nota bargain.</p>',
            'how-to-run-google-ads-for-your-business-in-india-2026-guide' => '<p>Google Ads guide overview.</p>',
        ];

        foreach ($seeds as $slug => $content) {
            Blog::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => ucwords(str_replace('-', ' ', $slug)),
                    'content' => $content,
                    'is_published' => true,
                    'published_at' => now()->subDays(2),
                ]
            );
        }

        $migration = require database_path('migrations/2026_12_22_000007_improve_blog_readability_and_topic_closings.php');
        $migration->up();

        $cases = [
            ['/blog/website-development-cost-india-2026', 'Plan Your Website Budget with Confidence', 'See our website packages from ₹7,999 →', 'https://backendcodersindia.com/packages'],
            ['/blog/what-is-erp-software-and-does-your-business-need-it', 'Choose the Right ERP and POS Solution for Your Business', 'Talk to us about ERP and POS software for your Kanpur business →', 'https://backendcodersindia.com/page/erp-pos-software'],
            ['/blog/seo-vs-google-ads-which-is-better-for-your-business-in-india', 'Choose the Right Mix of SEO and Google Ads', 'Get a free SEO audit →', 'https://backendcodersindia.com/seo'],
            ['/blog/what-is-local-seo-and-why-every-kanpur-business', 'Help Local Customers Find Your Business', 'Explore local SEO services in Kanpur →', 'https://backendcodersindia.com/page/local-seo'],
            ['/blog/custom-software-vs-off-the-shelf-which-is-better-for-your-business', 'Choose Software That Fits Your Business Operations', 'Discuss a custom web application →', 'https://backendcodersindia.com/page/custom-web-applications'],
            ['/blog/mobile-app-development-cost-india', 'Plan Your Mobile App Development Budget', 'See our app packages from ₹19,999 →', 'https://backendcodersindia.com/packages'],
            ['/blog/how-to-run-google-ads-for-your-business-in-india-2026-guide', 'Run Google Ads Campaigns with a Clear Plan', 'Get help with Google Ads in Kanpur →', 'https://backendcodersindia.com/page/ppc-ads-google-ads'],
        ];

        foreach ($cases as [$url, $heading, $ctaText, $ctaHref]) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSee($heading);
            $response->assertSee($ctaText);
            $response->assertSee($ctaHref);
            $response->assertDontSee('Final Thoughts');
        }

        // Verify second CTA on SEO vs Google Ads
        $this->get('/blog/seo-vs-google-ads-which-is-better-for-your-business-in-india')
            ->assertSee('Plan a Google Ads campaign →')
            ->assertSee('https://backendcodersindia.com/page/ppc-ads-google-ads');

        // Verify Fix J / Fix H spacing fixes on Mobile & Website Cost
        $this->get('/blog/mobile-app-development-cost-india')
            ->assertDontSee('to₹30,00,000')
            ->assertDontSee('andstreaming')
            ->assertSee('to ₹30,00,000')
            ->assertSee('and streaming')
            ->assertSee('not a');
    }
}
