<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogImageTablesConversionTest extends TestCase
{
    use RefreshDatabase;

    public function test_image_based_pricing_and_comparison_tables_are_converted_to_semantic_html(): void
    {
        $articles = [
            'website-development-cost-india-2026' => '<p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1796629691_062Y5mfxBw.png" alt="website development cost"></p>',
            'what-is-erp-software-and-does-your-business-need-it' => '<p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1794997622_8fyytaVmD8.png" alt="ERP cost comparison"></p>',
            'custom-software-vs-off-the-shelf-which-is-better-for-your-business' => '<p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1794828603_rPR0EON4u5.png" alt="9 differences"></p><p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1794829350_pLICqBhHZ6.png" alt="5yr cost"></p>',
            'seo-vs-google-ads-which-is-better-for-your-business-in-india' => '<p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1797403758_s81afpw0k6.png" alt="monthly budget"></p><p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1797403825_xsrAS5TYdL.png" alt="cost per lead"></p>',
            'mobile-app-development-cost-india' => '<p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1797415480_cnQwweAPyB.webp" alt="mobile development cost"></p>',
            'how-to-choose-a-website-development-company' => '<p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1793686940_dJTZrg8N0n.png" alt="table"></p>',
            'how-to-run-google-ads-for-your-business-in-india-2026-guide' => '<p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1797490838_rxs9uxOdQP.webp" alt="Realistic Google Ads Budgets"></p>',
        ];

        foreach ($articles as $slug => $content) {
            Blog::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => ucwords(str_replace('-', ' ', $slug)),
                    'content' => $content,
                    'is_published' => true,
                    'published_at' => now()->subDays(3),
                ]
            );
        }

        $migration = require database_path('migrations/2026_12_22_000003_convert_image_tables_to_semantic_html_tables.php');
        $migration->up();

        // 1. Website cost guide
        $r1 = $this->get('/blog/website-development-cost-india-2026');
        $r1->assertOk();
        $r1->assertDontSee('editor_1796629691_062Y5mfxBw.png');
        $r1->assertSee('<div class="blog-table-wrapper">', false);
        $r1->assertSee('<caption>Website Development Cost in India (2026)</caption>', false);
        $r1->assertSee('<th scope="col">Website type</th>', false);
        $r1->assertSee('₹75,000 – ₹5,00,000+');
        $r1->assertSee('Illustrative market ranges, not quotations.');

        // 2. ERP cost comparison
        $r2 = $this->get('/blog/what-is-erp-software-and-does-your-business-need-it');
        $r2->assertOk();
        $r2->assertDontSee('editor_1794997622_8fyytaVmD8.png');
        $r2->assertSee('<caption>ERP Cost Comparison</caption>', false);
        $r2->assertSee('Tally / Accounting Software');
        $r2->assertSee('₹3 lakh – ₹15 lakh+ project cost');

        // 3. Custom vs Off-the-Shelf (9 differences + 5-year cost)
        $r3 = $this->get('/blog/custom-software-vs-off-the-shelf-which-is-better-for-your-business');
        $r3->assertOk();
        $r3->assertDontSee('editor_1794828603_rPR0EON4u5.png');
        $r3->assertDontSee('editor_1794829350_pLICqBhHZ6.png');
        $r3->assertSee('1. Initial Cost');
        $r3->assertSee('9. Long-term Cost');
        $r3->assertSee('₹8,60,000');

        // 4. SEO vs Google Ads
        $r4 = $this->get('/blog/seo-vs-google-ads-which-is-better-for-your-business-in-india');
        $r4->assertOk();
        $r4->assertDontSee('editor_1797403758_s81afpw0k6.png');
        $r4->assertDontSee('editor_1797403825_xsrAS5TYdL.png');
        $r4->assertSee('₹8,000 – ₹15,000');
        $r4->assertSee('₹800 – ₹3,000+');

        // 5. Mobile App Cost
        $r5 = $this->get('/blog/mobile-app-development-cost-india');
        $r5->assertOk();
        $r5->assertDontSee('editor_1797415480_cnQwweAPyB.webp');
        $r5->assertSee('Google Play Store: ₹2,000 (one-time)');
        $r5->assertSee('OS updates: ₹20,000–₹1,00,000/year');

        // 6 & 7. Additional articles
        $r6 = $this->get('/blog/how-to-choose-a-website-development-company');
        $r6->assertOk();
        $r6->assertDontSee('editor_1793686940_dJTZrg8N0n.png');
        $r6->assertSee('Professional Custom Website');

        $r7 = $this->get('/blog/how-to-run-google-ads-for-your-business-in-india-2026-guide');
        $r7->assertOk();
        $r7->assertDontSee('editor_1797490838_rxs9uxOdQP.webp');
        $r7->assertSee('Local service business (Kanpur/UP)');
    }
}
