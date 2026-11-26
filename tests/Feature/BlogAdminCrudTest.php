<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogAdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_authenticated_user_can_create_blog_with_image_and_metadata(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

        $file = UploadedFile::fake()->create('post.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($user)->post(route('blogs.store'), [
            'title' => 'Complete Guide to Modern Web Architecture',
            'slug' => 'complete-guide-to-modern-web-architecture',
            'category_id' => $category->id,
            'excerpt' => 'A practical overview of building scalable web apps.',
            'content' => '<h2>Introduction</h2><p>Modern web development requires clear design patterns.</p>',
            'meta_title' => 'Complete Guide to Modern Web Architecture | Backend Coders',
            'meta_description' => 'A comprehensive guide to building resilient web systems in 2026.',
            'meta_keywords' => str_repeat('web development, laravel, architecture, ', 10), // long keywords
            'image' => $file,
            'is_published' => '1',
            'is_featured' => '1',
            'table_of_contents' => [
                ['title' => 'Introduction', 'anchor' => 'introduction'],
            ],
            'faqs' => [
                ['question' => 'What is modern architecture?', 'answer' => 'It is decoupled and scalable.'],
            ],
        ]);

        $response->assertRedirect(route('blogs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('blogs', [
            'slug' => 'complete-guide-to-modern-web-architecture',
            'category_id' => $category->id,
            'is_published' => 1,
            'is_featured' => 1,
        ]);

        $blog = Blog::where('slug', 'complete-guide-to-modern-web-architecture')->first();
        $this->assertNotNull($blog);
        $this->assertNotNull($blog->image);
        $this->assertLessThanOrEqual(255, strlen($blog->meta_keywords ?? ''));
    }

    public function test_editor_image_upload_endpoint_returns_json(): void
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('screenshot.png', 50, 'image/png');

        $response = $this->actingAs($user)->postJson(route('blogs.upload-image'), [
            'image' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'url',
            'path',
            'filename',
        ]);
        $this->assertTrue($response->json('success'));
    }

    public function test_editor_image_upload_rejects_non_image_files(): void
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->actingAs($user)->postJson(route('blogs.upload-image'), [
            'image' => $file,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
    }

    public function test_blog_update_works_reliably(): void
    {
        $user = User::factory()->create();
        $blog = Blog::create([
            'title' => 'Original Blog Title',
            'slug' => 'original-blog-title',
            'content' => '<p>Original content</p>',
            'is_published' => false,
        ]);

        $response = $this->actingAs($user)->put(route('blogs.update', $blog), [
            'title' => 'Updated Blog Title',
            'slug' => 'updated-blog-title',
            'content' => '<h2>Updated Section</h2><p>New content</p>',
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('blogs.index'));
        $this->assertDatabaseHas('blogs', [
            'id' => $blog->id,
            'title' => 'Updated Blog Title',
            'slug' => 'updated-blog-title',
            'is_published' => 1,
        ]);
    }
}
