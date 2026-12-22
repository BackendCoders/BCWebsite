<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogExternalAuthorityLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_external_authority_links_are_added_and_preserved_in_blogs(): void
    {
        $articles = [
            'what-is-local-seo-and-why-every-kanpur-business' => '<p>Local results depend mainly on relevance, distance and prominence.</p><ul><li>Never buy fake reviews or offer rewards in exchange for positive reviews.</li></ul>',
            'what-is-erp-software-and-does-your-business-need-it' => '<p>Tally Prime\'s official India pricing currently lists Silver at ₹22,500 for a lifetime licence and Gold at ₹67,500, excluding GST.</p><ul><li>E-invoice and e-way bill workflows, where applicable.</li></ul>',
            'seo-vs-google-ads-which-is-better-for-your-business-in-india' => '<p>Your business can appear in sponsored search results if your campaign is eligible and wins the adauction.</p>',
            'how-to-run-google-ads-for-your-business-in-india-2026-guide' => '<p>Google Ads runs an auction every time someone searches on Google.</p><p>Set this up before your campaign goes live.</p><p>Not using location targeting correctly wastes budget.</p>',
        ];

        foreach ($articles as $slug => $content) {
            Blog::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => ucwords(str_replace('-', ' ', $slug)),
                    'content' => $content,
                    'is_published' => true,
                    'published_at' => now()->subDays(4),
                ]
            );
        }

        $migration = require database_path('migrations/2026_12_22_000004_add_verified_external_authority_links_to_blogs.php');
        $migration->up();

        // A. Local SEO guide
        $r1 = $this->get('/blog/what-is-local-seo-and-why-every-kanpur-business');
        $r1->assertOk();
        $r1->assertSee('<a href="https://support.google.com/business/answer/7091" target="_blank" rel="noopener noreferrer">relevance, distance and prominence</a>', false);
        $r1->assertSee('<a href="https://support.google.com/contributionpolicy/answer/7400114" target="_blank" rel="noopener noreferrer">Never buy fake reviews or offer rewards in exchange for positive reviews</a>', false);

        // B. ERP guide
        $r2 = $this->get('/blog/what-is-erp-software-and-does-your-business-need-it');
        $r2->assertOk();
        $r2->assertSee('<a href="https://tallysolutions.com/buy-tally/" target="_blank" rel="noopener noreferrer">Tally Prime\'s official India pricing</a>', false);
        $r2->assertSee('<a href="https://einvoice.gst.gov.in/" target="_blank" rel="noopener noreferrer">E-invoice</a>', false);
        $r2->assertSee('<a href="https://ewaybillgst.gov.in/" target="_blank" rel="noopener noreferrer">e-way bill</a>', false);

        // C. SEO vs Google Ads
        $r3 = $this->get('/blog/seo-vs-google-ads-which-is-better-for-your-business-in-india');
        $r3->assertOk();
        $r3->assertDontSee('adauction');
        $r3->assertSee('<a href="https://support.google.com/google-ads/answer/142918" target="_blank" rel="noopener noreferrer">ad auction</a>', false);

        // D. How to Run Google Ads
        $r4 = $this->get('/blog/how-to-run-google-ads-for-your-business-in-india-2026-guide');
        $r4->assertOk();
        $r4->assertSee('<a href="https://support.google.com/google-ads/answer/142918" target="_blank" rel="noopener noreferrer">Google Ads runs an auction</a>', false);
        $r4->assertSee('<a href="https://support.google.com/google-ads/answer/6324971" target="_blank" rel="noopener noreferrer">campaign goes live</a>', false);
        $r4->assertSee('<a href="https://support.google.com/google-ads/answer/1704368" target="_blank" rel="noopener noreferrer">location targeting</a>', false);
    }
}
