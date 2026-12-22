<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogDateTrackingTest extends TestCase
{
    use RefreshDatabase;

    private function extractBlogPosting(string $html): array
    {
        preg_match_all('/<script[^>]*type="application\/ld\+json"[^>]*>(.*?)<\/script>/is', $html, $matches);
        foreach ($matches[1] as $raw) {
            $decoded = json_decode(trim($raw), true);
            if (($decoded['@type'] ?? '') === 'BlogPosting') {
                return $decoded;
            }
        }

        $this->fail('BlogPosting JSON-LD not found.');
    }

    public function test_never_updated_post_hides_last_updated_and_omits_date_modified(): void
    {
        $cat = Category::create(['name' => 'SEO', 'slug' => 'seo']);
        $publishedAt = now()->subDays(10)->startOfSecond();

        $blog = Blog::create([
            'category_id' => $cat->id,
            'title' => 'Never Updated Post',
            'slug' => 'never-updated-post',
            'content' => '<h2>Intro</h2><p>Original body.</p>',
            'is_published' => true,
            'published_at' => $publishedAt,
            'content_updated_at' => null,
        ]);

        $res = $this->get('/blog/'.$blog->slug);
        $res->assertOk();
        $res->assertSee($publishedAt->format('F d, Y'), false);
        $res->assertDontSee('Last updated', false);

        $schema = $this->extractBlogPosting($res->getContent());
        $this->assertSame($publishedAt->toIso8601String(), $schema['datePublished']);
        $this->assertArrayNotHasKey('dateModified', $schema);
    }

    public function test_meaningfully_updated_post_displays_last_updated_and_matching_date_modified(): void
    {
        $cat = Category::create(['name' => 'Software', 'slug' => 'software']);
        $publishedAt = now()->subDays(12)->startOfSecond();
        $updatedAt = now()->subDays(2)->startOfSecond();

        $blog = Blog::create([
            'category_id' => $cat->id,
            'title' => 'Meaningfully Updated Post',
            'slug' => 'meaningfully-updated-post',
            'content' => '<h2>Intro</h2><p>Updated body.</p>',
            'is_published' => true,
            'published_at' => $publishedAt,
            'content_updated_at' => $updatedAt,
        ]);

        $res = $this->get('/blog/'.$blog->slug);
        $res->assertOk();
        $res->assertSee($publishedAt->format('F d, Y'), false);
        $res->assertSee('Last updated', false);
        $res->assertSee($updatedAt->format('F d, Y'), false);

        $schema = $this->extractBlogPosting($res->getContent());
        $this->assertSame($publishedAt->toIso8601String(), $schema['datePublished']);
        $this->assertSame($updatedAt->toIso8601String(), $schema['dateModified']);
    }

    public function test_unchanged_save_and_admin_only_save_preserve_content_updated_at_while_content_edit_updates_it(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $cat = Category::create(['name' => 'Engineering', 'slug' => 'engineering']);
        $publishedAt = now()->subDays(10)->startOfSecond();

        $this->actingAs($user)->post(route('blogs.store'), [
            'title' => 'Lifecycle Tracked Post',
            'slug' => 'lifecycle-tracked-post',
            'category_id' => $cat->id,
            'excerpt' => 'Short excerpt.',
            'content' => '<h2>Section</h2><p>Initial body.</p>',
            'meta_title' => 'Lifecycle Tracked Post',
            'meta_description' => 'Initial meta description.',
            'is_published' => '1',
        ])->assertRedirect(route('blogs.index'));

        $blog = Blog::where('slug', 'lifecycle-tracked-post')->firstOrFail();
        $this->assertNull($blog->content_updated_at);

        // Backdate published_at to simulate a 10-day-old post
        $blog->forceFill(['published_at' => $publishedAt])->save();

        // Test C: Save without making changes -> content_updated_at remains null
        $this->actingAs($user)->put(route('blogs.update', $blog), [
            'title' => $blog->title,
            'slug' => $blog->slug,
            'category_id' => $cat->id,
            'excerpt' => $blog->excerpt,
            'content' => $blog->content,
            'meta_title' => $blog->meta_title,
            'meta_description' => $blog->meta_description,
            'is_published' => '1',
        ])->assertRedirect(route('blogs.index'));

        $blog->refresh();
        $this->assertNull($blog->content_updated_at);
        $this->assertSame($publishedAt->toDateTimeString(), $blog->published_at->toDateTimeString());

        // Test D: Update unrelated administrative field (is_featured) -> content_updated_at remains null
        $this->actingAs($user)->put(route('blogs.update', $blog), [
            'title' => $blog->title,
            'slug' => $blog->slug,
            'category_id' => $cat->id,
            'excerpt' => $blog->excerpt,
            'content' => $blog->content,
            'meta_title' => $blog->meta_title,
            'meta_description' => $blog->meta_description,
            'is_published' => '1',
            'is_featured' => '1',
        ])->assertRedirect(route('blogs.index'));

        $blog->refresh();
        $this->assertNull($blog->content_updated_at);

        // Test E: Update article content -> content_updated_at is set and published_at is preserved
        $this->actingAs($user)->put(route('blogs.update', $blog), [
            'title' => $blog->title,
            'slug' => $blog->slug,
            'category_id' => $cat->id,
            'excerpt' => $blog->excerpt,
            'content' => '<h2>Section</h2><p>Meaningfully revised body.</p>',
            'meta_title' => $blog->meta_title,
            'meta_description' => $blog->meta_description,
            'is_published' => '1',
            'is_featured' => '1',
        ])->assertRedirect(route('blogs.index'));

        $blog->refresh();
        $this->assertNotNull($blog->content_updated_at);
        $this->assertSame($publishedAt->toDateTimeString(), $blog->published_at->toDateTimeString());

        $res = $this->get('/blog/'.$blog->slug);
        $res->assertOk()->assertSee('Last updated', false);
        $schema = $this->extractBlogPosting($res->getContent());
        $this->assertSame($blog->content_updated_at->toIso8601String(), $schema['dateModified']);
    }
}
