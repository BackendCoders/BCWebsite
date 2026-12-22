<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoBlogCannibalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seo_blog_retitling_internal_link_and_word_spacing_fix(): void
    {
        $originalContent = <<<'HTML'
<p>In today's digital world, having a website is not enough to grow a business.</p>
<p>This is where <a href="https://backendcodersindia.com/seo" rel="noopener noreferrer" target="_blank">SEO services in Kanpur</a> can make a difference.</p>
<p>With more customers searching online, businesses needto make it easier for people to find their products and services.</p>
<p>Results depend on website quality, competition, content relevance andconsistent optimisation.</p>
<p>Be cautious ofpromises of guaranteed rankings or instant results.</p>
<p>For example, a local service provider may target searches related to SEO services, digital marketing orwebsite development in Kanpur.</p>
<p>Important SEO activitiesinclude improving page titles, meta descriptions, heading structure, internal links and image descriptions.</p>
<p>Businesses can publishinformative blog posts, practical guides, service explanations and genuine case studies.</p>
<p>Content should provide original value instead of simply repeating information already available onother websites.</p>
<p>Businesses should combine technical improvements with useful content, good navigation, clear callsto action and a trust worthy presentation of their services.</p>
<p>Businesses that focus on providing value to their audiencecan build a stronger foundation for long-term organic growth.</p>
HTML;

        Blog::updateOrCreate(
            ['slug' => 'how-seo-services-in-kanpur-help-businesses-grow-online'],
            [
                'title' => 'How SEO Services in Kanpur Help Businesses Grow Online',
                'meta_title' => 'SEO Services in Kanpur: A Guide to Online Growth',
                'meta_description' => 'Discover how SEO services in Kanpur help businesses improve Google visibility, attract relevant visitors and build a stronger online presence.',
                'content' => $originalContent,
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ]
        );

        $migration = require database_path('migrations/2026_12_22_000002_retitle_seo_kanpur_blog_and_fix_spacing.php');
        $migration->up();

        $response = $this->get('/blog/how-seo-services-in-kanpur-help-businesses-grow-online');
        $response->assertOk();

        $response->assertSee('<title>How SEO Helps Kanpur Businesses Get More Enquiries</title>', false);
        $response->assertSee('How SEO Helps Kanpur Businesses Get More Enquiries');
        $response->assertSee('How SEO works for Kanpur businesses: what it involves, how long it takes and what results to expect. A practical guide for local business owners.');
        $response->assertSee('<link rel="canonical" href="https://backendcodersindia.com/blog/how-seo-services-in-kanpur-help-businesses-grow-online">', false);
        $response->assertSee('<a href="https://backendcodersindia.com/seo">SEO services in Kanpur</a>', false);

        // Verify all run-together words are fixed
        foreach (['needto', 'andconsistent', 'ofpromises', 'orwebsite', 'activitiesinclude', 'publishinformative', 'onother', 'callsto', 'audiencecan'] as $bad) {
            $response->assertDontSee($bad);
        }
        foreach (['need to', 'and consistent', 'of promises', 'or website', 'activities include', 'publish informative', 'on other', 'calls to', 'audience can'] as $good) {
            $response->assertSee($good);
        }

        // Verify /seo remains HTTP 200 and keeps its commercial positioning
        $seoResponse = $this->get('/seo');
        $seoResponse->assertOk();
        $seoResponse->assertSee('SEO Company in Kanpur');
    }
}
