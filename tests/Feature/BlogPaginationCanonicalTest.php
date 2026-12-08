<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPaginationCanonicalTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_category_pagination_has_self_referencing_canonicals_and_validates_pages(): void
    {
        $tech = Category::create(['name' => 'Technology', 'slug' => 'technology']);
        $seo = Category::create(['name' => 'SEO Guides', 'slug' => 'seo-guides']);

        // 15 posts in Technology -> 3 pages (6 per page)
        for ($i = 1; $i <= 15; $i++) {
            Blog::create([
                'category_id' => $tech->id,
                'title' => "Tech Post {$i}",
                'slug' => "tech-post-{$i}",
                'content' => "<p>Content {$i}</p>",
                'is_published' => true,
                'published_at' => now()->subMinutes($i),
            ]);
        }

        // 8 posts in SEO Guides -> 2 pages
        for ($i = 1; $i <= 8; $i++) {
            Blog::create([
                'category_id' => $seo->id,
                'title' => "SEO Post {$i}",
                'slug' => "seo-post-{$i}",
                'content' => "<p>SEO Content {$i}</p>",
                'is_published' => true,
                'published_at' => now()->subMinutes($i),
            ]);
        }

        // Page 1
        $r1 = $this->get('/blog/category/technology');
        $r1->assertOk()
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/blog/category/technology">', false);
        $this->assertSame(1, substr_count($r1->getContent(), 'rel="canonical"'));

        // Page 2
        $r2 = $this->get('/blog/category/technology?page=2');
        $r2->assertOk()
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/blog/category/technology?page=2">', false)
            ->assertDontSee('<link rel="canonical" href="https://backendcodersindia.com/blog/category/technology">', false);
        $this->assertSame(1, substr_count($r2->getContent(), 'rel="canonical"'));

        // Page 3 (last valid page)
        $r3 = $this->get('/blog/category/technology?page=3');
        $r3->assertOk()
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/blog/category/technology?page=3">', false);
        $this->assertSame(1, substr_count($r3->getContent(), 'rel="canonical"'));

        // Second category page 2
        $this->get('/blog/category/seo-guides?page=2')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/blog/category/seo-guides?page=2">', false);

        // Query-filtered /blog?category=id&page=2
        $this->get('/blog?category=' . $tech->id . '&page=2')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/blog?category=' . $tech->id . '&amp;page=2">', false);

        // Invalid pagination values -> 404
        $this->get('/blog/category/technology?page=0')->assertNotFound();
        $this->get('/blog/category/technology?page=abc')->assertNotFound();
        $this->get('/blog/category/technology?page=4')->assertNotFound();
    }
}
