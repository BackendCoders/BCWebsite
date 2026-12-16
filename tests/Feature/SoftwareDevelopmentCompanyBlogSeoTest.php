<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SoftwareDevelopmentCompanyBlogSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_old_indexed_url_redirects_301_with_query_params_to_canonical_url(): void
    {
        $category = Category::create([
            'name' => 'Software Development Company',
            'slug' => 'software-development-company',
        ]);

        Blog::create([
            'category_id' => $category->id,
            'title' => 'How to Choose a Software Development Company in India',
            'slug' => 'how-to-choose-a-software-development-company-in-india',
            'content' => '<h2>Overview</h2><p>Guide content.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $redirect = $this->get('/blog/how-to-choose-a-software-development-companyin-india?utm_source=google');
        $redirect->assertStatus(301);
        $redirect->assertRedirect(route('frontend.blog-detail', [
            'slug' => 'how-to-choose-a-software-development-company-in-india',
            'utm_source' => 'google',
        ]));

        $canonical = $this->get('/blog/how-to-choose-a-software-development-company-in-india');
        $canonical->assertStatus(200);
        $canonical->assertSee('<link rel="canonical" href="https://backendcodersindia.com/blog/how-to-choose-a-software-development-company-in-india">', false);

        // Unknown blog slugs still return 404
        $this->get('/blog/non-existent-random-slug-xyz')->assertStatus(404);
    }

    public function test_migration_fixes_headings_toc_faq_spaces_images_links_and_schema(): void
    {
        $category = Category::create([
            'name' => 'Software Development Company',
            'slug' => 'software-development-company',
        ]);

        Storage::fake('public');
        Storage::disk('public')->put('blogs/sample.jpg', 'fake-image-content');

        $recentBlog = Blog::create([
            'category_id' => $category->id,
            'title' => 'Another Blog Post',
            'slug' => 'another-blog-post',
            'image' => 'blogs/sample.jpg',
            'content' => '<h2>Intro</h2><p>Sample.</p>',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $liveBodyHtml = file_get_contents('C:/Users/Hp/.gemini/antigravity/brain/4c9e0b59-0bdf-4ed9-9dfc-54077a4b0de1/scratch/software_blog_body.html');
        if ($liveBodyHtml === false) {
            $this->markTestSkipped('Scratch live HTML fixture not present.');
        }

        $blog = Blog::create([
            'category_id' => $category->id,
            'title' => 'How to Choose a Software Development Company in India',
            'slug' => 'how-to-choose-a-software-development-company-in-india',
            'meta_title' => 'How to Choose a Software Development Company in India',
            'meta_description' => 'Looking for a software development company in India? Learn how to compare developers, pricing, experience, support and avoid common hiring mistakes.',
            'image' => 'blogs/r6uECExxS1IGo9byhPQZLkDPRq3vXyzM2klr6r7L.jpg',
            'content' => $liveBodyHtml,
            'is_published' => true,
            'published_at' => '2026-12-01 14:29:42',
            'updated_at' => '2026-12-07 16:55:05',
        ]);

        $migration = require database_path('migrations/2026_12_16_000004_optimize_software_development_company_blog.php');
        $migration->up();

        $blog->refresh();

        // Duplicate featured image removed, 1.6MB PNG replaced with optimized 1200x600 JPG + descriptive alt
        $this->assertStringNotContainsString('editor_1796115233_4rZRrCwunG.jpg', $blog->content);
        $this->assertStringNotContainsString('editor_1796112567_wt394SdVo6.png', $blog->content);
        $this->assertStringContainsString('fixed-price-vs-time-and-material.jpg', $blog->content);
        $this->assertStringContainsString('width="1200"', $blog->content);
        $this->assertStringContainsString('height="600"', $blog->content);

        // Missing spaces fixed
        foreach (['tobuild', 'mayhave', 'aparticular', 'goodsoftware', 'mayoffer', 'pointof', 'andprogress', 'Howwill', 'Howdoyoutest', 'Whoownsthesource', 'youprovide', 'Manybusinesses', 'Nolive', 'Nowritten', 'Noclear', 'Noexplanation', 'notselect'] as $typo) {
            $this->assertStringNotContainsString($typo, $blog->content);
        }

        // Semantic H2/H3 headings & FAQ exist
        foreach ([
            '2. Make Sure They Understand Your Business',
            'Questions to Ask Before Hiring a Software Development Company',
            'Fixed-Price vs Time-and-Material: Which Is Better?',
            'Local Software Company vs Remote Development Company',
            'Red Flags to Watch Before Hiring',
            'How to Make the Right Final Decision',
            'Frequently Asked Questions',
            'Final Thoughts',
        ] as $heading) {
            $this->assertStringContainsString($heading, $blog->content);
        }

        // Verified internal links present
        foreach ([
            '/page/mobile-app-development',
            '/page/erp-pos-software',
            '/service',
            '/page/custom-web-applications',
            '/project',
            '/contact',
        ] as $linkPath) {
            $this->assertStringContainsString($linkPath, $blog->content);
        }

        // Every TOC anchor resolves to an existing ID in content
        $toc = $blog->table_of_contents ?? [];
        $this->assertNotEmpty($toc);
        $anchors = array_column($toc, 'anchor');
        $this->assertSame(count($anchors), count(array_unique($anchors)));
        foreach ($anchors as $anchor) {
            $this->assertStringContainsString('id="'.$anchor.'"', $blog->content);
        }
        $this->assertContains('frequently-asked-questions', $anchors);

        // Render page and validate BreadcrumbList & recent-post thumbnail query string
        $response = $this->get('/blog/'.$blog->slug);
        $response->assertStatus(200);
        $response->assertSee('blogs/sample.jpg?w=160&amp;h=128', false);

        $html = $response->getContent();
        preg_match_all('/<script[^>]*type="application\/ld\+json"[^>]*>(.*?)<\/script>/is', $html, $matches);
        $breadcrumbFound = false;
        foreach ($matches[1] as $json) {
            $decoded = json_decode(trim($json), true);
            if (($decoded['@type'] ?? '') === 'BreadcrumbList') {
                $breadcrumbFound = true;
                $this->assertCount(3, $decoded['itemListElement']);
                $this->assertSame('How to Choose a Software Development Company in India', $decoded['itemListElement'][2]['name']);
                $this->assertSame('https://backendcodersindia.com/blog/how-to-choose-a-software-development-company-in-india', $decoded['itemListElement'][2]['item']);
            }
        }
        $this->assertTrue($breadcrumbFound);
    }
}
