<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogAuthorTest extends TestCase
{
    use RefreshDatabase;

    public function test_author_profile_page_displays_author_bio_and_published_posts(): void
    {
        $author = Author::where('slug', 'ravindra-verma')->firstOrFail();
        $category = Category::create([
            'name' => 'Engineering',
            'slug' => 'engineering',
        ]);

        $publishedPost = Blog::create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'title' => 'Laravel Architecture Guide',
            'slug' => 'laravel-architecture-guide',
            'excerpt' => 'How to structure large Laravel apps.',
            'content' => '<p>Detailed guide content.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Blog::create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'title' => 'Unpublished Draft Post',
            'slug' => 'unpublished-draft-post',
            'content' => '<p>Draft content.</p>',
            'is_published' => false,
        ]);

        $response = $this->get(route('frontend.author', $author->slug));

        $response->assertOk()
            ->assertSee('Ravindra Verma')
            ->assertSee('Founder and Chief Executive Officer')
            ->assertSee($publishedPost->title)
            ->assertDontSee('Unpublished Draft Post')
            ->assertSee('"@type": "ProfilePage"', false)
            ->assertSee('"@type": "Person"', false);
    }

    public function test_blog_detail_renders_person_schema_and_links_to_author_profile(): void
    {
        $author = Author::create([
            'name' => 'Asha Sharma',
            'slug' => 'asha-sharma',
            'designation' => 'Lead Technical SEO Strategist',
            'bio' => 'Specializes in Core Web Vitals, schema markup, and organic growth.',
            'linkedin_url' => 'https://www.linkedin.com/in/asha-sharma-seo/',
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'SEO',
            'slug' => 'seo',
        ]);

        $blog = Blog::create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'title' => 'Technical SEO Checklist',
            'slug' => 'technical-seo-checklist',
            'content' => '<p>Schema and crawlability tips.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get(route('frontend.blog-detail', $blog->slug));

        $response->assertOk()
            ->assertSee('Asha Sharma')
            ->assertSee('Lead Technical SEO Strategist')
            ->assertSee('Specializes in Core Web Vitals, schema markup, and organic growth.')
            ->assertSee(route('frontend.author', $author->slug))
            ->assertSee('"@type": "Person"', false);
    }

    public function test_unassigned_blog_post_falls_back_to_editorial_team_and_is_flagged_in_admin(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'ERP',
            'slug' => 'erp',
        ]);

        $blog = Blog::create([
            'category_id' => $category->id,
            'author_id' => null,
            'title' => 'What is ERP Software and Does Your Business Need It?',
            'slug' => 'what-is-erp-software-and-does-your-business-need-it',
            'content' => '<p>ERP overview.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get(route('frontend.blog-detail', $blog->slug))
            ->assertOk()
            ->assertSee('Backend Coders India Editorial Team')
            ->assertSee('"@type": "Organization"', false);

        $this->actingAs($user)
            ->get(route('blogs.index'))
            ->assertOk()
            ->assertSee('Needs Author');
    }

    public function test_admin_can_create_author_and_assign_to_blog_post(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Digital Marketing',
            'slug' => 'digital-marketing',
        ]);

        $blog = Blog::create([
            'category_id' => $category->id,
            'author_id' => null,
            'title' => 'SEO vs Google Ads',
            'slug' => 'seo-vs-google-ads-which-is-better-for-your-business-in-india',
            'content' => '<p>Comparison guide.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('authors.store'), [
                'name' => 'Priya Singh',
                'designation' => 'Performance Marketing Lead',
                'bio' => 'Manages paid search and organic acquisition campaigns.',
                'is_active' => 1,
            ])
            ->assertRedirect(route('authors.index'));

        $author = Author::where('name', 'Priya Singh')->firstOrFail();

        $this->actingAs($user)
            ->put(route('blogs.update', $blog), [
                'category_id' => $category->id,
                'author_id' => $author->id,
                'title' => $blog->title,
                'content' => $blog->content,
                'is_published' => 1,
            ])
            ->assertRedirect(route('blogs.index'));

        $this->assertDatabaseHas('blogs', [
            'id' => $blog->id,
            'author_id' => $author->id,
        ]);

        // Sitemap includes active author with published post
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(url('/author/' . $author->slug), false);

        // Author with 0 published posts returns 404 (no empty author pages)
        $emptyAuthor = Author::create([
            'name' => 'Empty Author',
            'slug' => 'empty-author',
            'is_active' => true,
        ]);
        $this->get(route('frontend.author', $emptyAuthor->slug))->assertNotFound();

        // Invalid LinkedIn URL rejected
        $this->actingAs($user)
            ->post(route('authors.store'), [
                'name' => 'Bad LinkedIn',
                'linkedin_url' => 'https://example.com/not-linkedin',
            ])
            ->assertSessionHasErrors('linkedin_url');
    }
}
