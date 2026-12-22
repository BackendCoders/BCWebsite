<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteCostBlogPricingTest extends TestCase
{
    use RefreshDatabase;

    public function test_cost_guide_migration_replaces_outdated_company_pricing_and_labels_market_table(): void
    {
        $originalContent = <<<'HTML'
<p>Website development costs in India range from ₹8,000 to ₹5,00,000 or more.</p>
<h2 id="website-development-cost-in-india-at-a-glance" class="scroll-mt-24">Website Development Cost in India: At a Glance</h2>
<p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1796629691_062Y5mfxBw.png" alt="website development cost"></p>
<ul><li>Web hosting: ₹3,000–₹20,000/year (shared to VPS)</li></ul>
<p>A well-built WordPress business website quoted at ₹35,000 will typically cost ₹42,000–₹55,000 in year one.</p>
<p>What Backend Coders India Charges for Website Development</p>
<p>To give you a direct, honest benchmark: our web development services in Kanpur are priced in line with the market ranges above. A standard WordPress business website for a Kanpur-based SME typically falls in the ₹20,000–₹55,000 range depending on the number of pages, design complexity, and integrations required.</p>
<p>We provide a detailed, itemised quote after a free 30-minute discovery call. The quote includes scope, timeline, payment milestones, and post-launch support terms — all in writing before any work begins.</p>
HTML;

        Blog::create([
            'title' => 'Website Development Cost in India (2026)',
            'slug' => 'website-development-cost-india-2026',
            'content' => $originalContent,
            'is_published' => true,
            'published_at' => now()->subDays(5),
        ]);

        $migration = require database_path('migrations/2026_12_22_000001_fix_website_development_cost_blog_pricing.php');
        $migration->up();

        $response = $this->get('/blog/website-development-cost-india-2026');
        $response->assertOk();

        $response->assertDontSee('₹20,000–₹55,000');
        $response->assertSee('Typical market ranges in India (not our prices)');
        $response->assertSee('Our website packages are listed openly: ₹7,999 (Basic Plan, Starter Business: a landing page for local businesses and professionals), ₹15,999 (Standard Plan, Growth Business: a complete multi-page business website with speed and SEO setup) and ₹24,999 (Premium Plan, Scale Business: portals, dynamic web apps and high-traffic sites).');
        $response->assertSee('See what each package includes →');
        $response->assertSee('https://backendcodersindia.com/packages');
        $response->assertSee('₹3,000–₹20,000/year');
        $response->assertSee('₹42,000–₹55,000');

        // Verify the label appears before the market image
        $body = $response->getContent();
        $labelPos = strpos($body, 'Typical market ranges in India (not our prices)');
        $imgPos = strpos($body, 'editor_1796629691_062Y5mfxBw.png');
        $this->assertNotFalse($labelPos);
        $this->assertNotFalse($imgPos);
        $this->assertLessThan($imgPos, $labelPos);
    }

    public function test_packages_page_displays_consistent_fixed_prices(): void
    {
        $response = $this->get('/packages');
        $response->assertOk();

        $response->assertSee('BASIC PLAN (Starter Business)');
        $response->assertSee('₹ 7,999/-');
        $response->assertSee('STANDARD PLAN (Growth Business)');
        $response->assertSee('₹ 15,999/-');
        $response->assertSee('CUSTOMISED / PREMIUM PLAN (Scale Business)');
        $response->assertSee('₹ 24,999/-');
        $response->assertSee('"price": "7999"', false);
        $response->assertSee('"price": "15999"', false);
        $response->assertSee('"price": "24999"', false);
    }
}
