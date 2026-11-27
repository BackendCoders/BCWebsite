<?php

namespace Tests\Feature;

use App\Models\OfficeEvent;
use App\Models\OfficeImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class OfficeGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_office_gallery_page_loads_with_workspace_events_and_people_sections(): void
    {
        OfficeImage::create([
            'title' => 'Main Engineering Hall',
            'caption' => 'Staging workstation in Kanpur office',
            'alt_text' => 'Kanpur developer desk at Backend Coders India',
            'image_path' => 'assets/images/office.jpg',
            'category' => 'Workspace & Infrastructure',
            'order' => 1,
            'is_featured' => true,
            'is_published' => true,
        ]);

        OfficeImage::create([
            'title' => 'Office Festival & Ethnic Day Celebration',
            'caption' => 'Team celebrations at Kanpur office',
            'alt_text' => 'Festival celebration with Backend Coders team',
            'image_path' => 'assets/images/team.jpg',
            'category' => 'Company Activities',
            'order' => 2,
            'is_featured' => true,
            'is_published' => true,
        ]);

        OfficeImage::create([
            'title' => 'Ravindra Verma – Founder & CEO',
            'caption' => 'Founder and CEO',
            'alt_text' => 'Ravindra Verma Founder and CEO',
            'image_path' => 'assets/images/ceo.webp',
            'category' => 'Team & People',
            'order' => 3,
            'is_featured' => false,
            'is_published' => true,
        ]);

        $response = $this->get('/office-gallery');

        $response->assertStatus(200);
        $response->assertSee('Life at Backend Coders India');
        $response->assertSee('Our Workspace &amp; Engineering Labs', false);
        $response->assertSee('Team Events, Celebrations &amp; Fun Activities', false);
        $response->assertSee('People &amp; Leadership Culture', false);
        $response->assertSee('galleryLightbox');
        $response->assertSee('gallery-card');
        $response->assertSee('assets/images/office.jpg');
        $response->assertSee('assets/images/team.jpg');
        $response->assertSee('assets/images/ceo.webp');
    }

    public function test_office_gallery_contains_valid_json_ld_schema(): void
    {
        OfficeImage::create([
            'title' => 'Sprint Room',
            'caption' => 'Sprint meeting area',
            'alt_text' => 'Sprint room in Kanpur',
            'image_path' => 'assets/images/team.jpg',
            'category' => 'Meeting & Collaboration',
            'order' => 1,
            'is_published' => true,
        ]);

        $response = $this->get('/office-gallery');

        $content = $response->getContent();
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $content, $matches);

        $this->assertNotEmpty($matches[1]);

        $foundBreadcrumb = false;
        $foundImageGallery = false;

        foreach ($matches[1] as $jsonString) {
            $data = json_decode(trim($jsonString), true);
            $this->assertNotNull($data, 'JSON-LD schema must be valid JSON: ' . $jsonString);

            $type = $data['@type'] ?? null;
            if ($type === 'BreadcrumbList') {
                $foundBreadcrumb = true;
            }
            if ($type === 'ImageGallery') {
                $foundImageGallery = true;
                $this->assertNotEmpty($data['image']);
            }
        }

        $this->assertTrue($foundBreadcrumb, 'BreadcrumbList schema missing');
        $this->assertTrue($foundImageGallery, 'ImageGallery schema missing');
    }

    public function test_office_gallery_works_gracefully_even_when_database_table_is_empty_or_missing(): void
    {
        // Drop the office_images table to simulate production environment before migrations run
        \Illuminate\Support\Facades\Schema::dropIfExists('office_images');

        $response = $this->get('/office-gallery');

        $response->assertStatus(200);
        $response->assertSee('Life at Backend Coders India');
        $response->assertSee('Our Workspace &amp; Engineering Labs', false);
        $response->assertSee('Team Events, Celebrations &amp; Fun Activities', false);
        $response->assertSee('People &amp; Leadership Culture', false);
        $response->assertSee('galleryLightbox');
    }

    public function test_guest_cannot_access_admin_office_gallery(): void
    {
        $response = $this->get('/office-images');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_admin_can_manage_office_images(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/office-images');
        $response->assertStatus(200);
        $response->assertSee('Office Gallery CMS');

        // Store new image
        $createResponse = $this->actingAs($admin)->post('/office-images', [
            'title' => 'New Kanpur Lab Photo',
            'caption' => 'A high tech desk configuration',
            'alt_text' => 'New Kanpur Lab Workstation',
            'category' => 'Workspace & Infrastructure',
            'order' => 5,
            'manual_path' => 'assets/images/work-space.jpg',
            'is_published' => 1,
        ]);

        $createResponse->assertRedirect('/office-images');
        $this->assertDatabaseHas('office_images', [
            'title' => 'New Kanpur Lab Photo',
            'category' => 'Workspace & Infrastructure',
        ]);

        $image = OfficeImage::where('title', 'New Kanpur Lab Photo')->first();

        // Update image
        $updateResponse = $this->actingAs($admin)->put("/office-images/{$image->id}", [
            'title' => 'Updated Kanpur Lab Photo',
            'caption' => 'Updated caption',
            'alt_text' => 'Updated alt',
            'category' => 'Office Interior',
            'order' => 1,
            'manual_path' => 'assets/images/office.jpg',
            'is_published' => 1,
        ]);

        $updateResponse->assertRedirect('/office-images');
        $this->assertDatabaseHas('office_images', [
            'id' => $image->id,
            'title' => 'Updated Kanpur Lab Photo',
            'category' => 'Office Interior',
        ]);

        // Delete image
        $deleteResponse = $this->actingAs($admin)->delete("/office-images/{$image->id}");
        $deleteResponse->assertRedirect('/office-images');
        $this->assertDatabaseMissing('office_images', [
            'id' => $image->id,
        ]);
    }

    public function test_show_redirects_to_edit_without_500_error(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $image = OfficeImage::create([
            'title' => 'Test Image for Show',
            'caption' => 'Test Caption',
            'alt_text' => 'Test Alt',
            'image_path' => 'assets/images/office.jpg',
            'category' => 'Workspace & Infrastructure',
            'order' => 1,
            'is_published' => true,
        ]);

        $response = $this->actingAs($admin)->get("/office-images/{$image->id}");
        $response->assertStatus(302);
        $response->assertRedirect(route('office-images.edit', $image));
    }

    public function test_create_and_edit_views_render_successfully(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $createResponse = $this->actingAs($admin)->get('/office-images/create');
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Upload Office Photos');

        $image = OfficeImage::create([
            'title' => 'Sample Image',
            'caption' => 'Sample Caption',
            'alt_text' => 'Sample Alt',
            'image_path' => 'assets/images/office.jpg',
            'category' => 'Workspace & Infrastructure',
            'order' => 1,
            'is_published' => true,
        ]);

        $editResponse = $this->actingAs($admin)->get("/office-images/{$image->id}/edit");
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Edit Office Photo');
        $editResponse->assertSee('Sample Image');
    }

    public function test_admin_can_toggle_published_and_featured_states(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $image = OfficeImage::create([
            'title' => 'Toggle Test Image',
            'caption' => 'Toggle Caption',
            'alt_text' => 'Toggle Alt',
            'image_path' => 'assets/images/office.jpg',
            'category' => 'Workspace & Infrastructure',
            'order' => 1,
            'is_featured' => false,
            'is_published' => true,
        ]);

        $togglePub = $this->actingAs($admin)->post("/office-images/{$image->id}/toggle/is_published");
        $togglePub->assertStatus(302);
        $this->assertFalse($image->fresh()->is_published);

        $toggleFeat = $this->actingAs($admin)->post("/office-images/{$image->id}/toggle/is_featured");
        $toggleFeat->assertStatus(302);
        $this->assertTrue($image->fresh()->is_featured);
    }

    public function test_office_images_index_handles_missing_table_gracefully(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        \Illuminate\Support\Facades\Schema::dropIfExists('office_images');

        $response = $this->actingAs($admin)->get('/office-images');
        $response->assertStatus(200);
        $response->assertSee('Office Gallery CMS');
    }

    public function test_admin_can_upload_images_via_post(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $file1 = \Illuminate\Http\UploadedFile::fake()->create('lab1.jpg', 200, 'image/jpeg');
        $file2 = \Illuminate\Http\UploadedFile::fake()->create('lab2.webp', 150, 'image/webp');

        $response = $this->actingAs($admin)->post('/office-images', [
            'category' => 'Workspace & Infrastructure',
            'title' => 'Uploaded Dev Lab',
            'caption' => 'A test dev lab caption',
            'images' => [$file1, $file2],
            'order' => 1,
            'is_published' => 1,
        ]);

        $response->assertRedirect('/office-images');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('office_images', [
            'title' => 'Uploaded Dev Lab',
            'category' => 'Workspace & Infrastructure',
        ]);
    }

    public function test_admin_can_seed_defaults_via_post(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post('/office-images/seed-defaults');
        $response->assertRedirect('/office-images');
        $response->assertSessionHas('success');
        $this->assertGreaterThanOrEqual(19, OfficeImage::count());
    }

    public function test_quill_assets_served_with_correct_status_and_mime_types(): void
    {
        $cssResponse = $this->get('/assets/css/quill.snow.css');
        $cssResponse->assertStatus(200);
        $this->assertStringContainsString('text/css', $cssResponse->headers->get('Content-Type'));

        $jsResponse = $this->get('/assets/js/quill.min.js');
        $jsResponse->assertStatus(200);
        $this->assertStringContainsString('javascript', $jsResponse->headers->get('Content-Type'));
    }

    public function test_office_images_page_does_not_load_quill_assets(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/office-images');
        $response->assertStatus(200);
        $response->assertDontSee('assets/css/quill.snow.css');
        $response->assertDontSee('assets/js/quill.min.js');
    }

    public function test_storage_image_and_missing_gallery_image_fallback(): void
    {
        // 1. Missing standalone hash image returns professional fallback with 200
        $response = $this->get('/YJyewIv1Dj1lAbGSyhJpGzPh1Zn5RCZ4oczHrhfX.jpg');
        $response->assertStatus(200);
        $this->assertStringContainsString('image/', $response->headers->get('Content-Type'));

        // 2. Storage fallback route for missing office gallery image
        $storageResponse = $this->get('/storage/office_gallery/YJyewIv1Dj1lAbGSyhJpGzPh1Zn5RCZ4oczHrhfX.jpg');
        $storageResponse->assertStatus(200);
        $this->assertStringContainsString('image/', $storageResponse->headers->get('Content-Type'));

        // 3. OfficeImage model getImageUrlAttribute fallback for missing file
        $model = new OfficeImage([
            'image_path' => 'YJyewIv1Dj1lAbGSyhJpGzPh1Zn5RCZ4oczHrhfX.jpg',
        ]);
        $this->assertStringContainsString('assets/images/office.jpg', $model->image_url);
    }

    public function test_admin_can_upload_five_images_at_once(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $files = [];
        for ($i = 1; $i <= 5; $i++) {
            $files[] = UploadedFile::fake()->create("batch_dev_station_{$i}.jpg", 150, 'image/jpeg');
        }

        $response = $this->actingAs($admin)->post('/office-images', [
            'category' => 'Workspace & Infrastructure',
            'title' => 'Sprint Coding Station',
            'caption' => 'High-performance workstations for software architects',
            'alt_text' => 'Sprint Coding Station in Kanpur',
            'order' => 10,
            'is_published' => 1,
            'images' => $files,
        ]);

        $response->assertRedirect('/office-images');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('office_images', [
            'title' => 'Sprint Coding Station',
            'category' => 'Workspace & Infrastructure',
        ]);
        $this->assertDatabaseHas('office_images', [
            'title' => 'Sprint Coding Station #2',
            'category' => 'Workspace & Infrastructure',
        ]);
        $this->assertDatabaseHas('office_images', [
            'title' => 'Sprint Coding Station #5',
            'category' => 'Workspace & Infrastructure',
        ]);
    }

    public function test_admin_can_upload_fifteen_images_at_once(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $files = [];
        for ($i = 1; $i <= 15; $i++) {
            $files[] = UploadedFile::fake()->create("rig_setup_{$i}.png", 100, 'image/png');
        }

        $response = $this->actingAs($admin)->post('/office-images', [
            'category' => 'Workspace & Infrastructure',
            'title' => 'Engineering Rig',
            'order' => 50,
            'is_published' => 1,
            'images' => $files,
        ]);

        $response->assertRedirect('/office-images');
        $this->assertDatabaseHas('office_images', ['title' => 'Engineering Rig']);
        $this->assertDatabaseHas('office_images', ['title' => 'Engineering Rig #15']);
    }

    public function test_ajax_upload_returns_json_response_with_per_image_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $file = UploadedFile::fake()->create('ajax_test_pod.webp', 120, 'image/webp');

        $response = $this->actingAs($admin)->postJson('/office-images', [
            'category' => 'Workspace & Infrastructure',
            'title' => 'Async Uploaded Pod',
            'caption' => 'Verified with automated JSON response',
            'alt_text' => 'Async Uploaded Pod in Kanpur',
            'order' => 1,
            'is_published' => 1,
            'images' => [$file],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'uploaded' => 1,
        ]);
        $this->assertDatabaseHas('office_images', [
            'title' => 'Async Uploaded Pod',
            'category' => 'Workspace & Infrastructure',
        ]);
    }

    public function test_admin_index_displays_category_counts_and_pagination(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        OfficeImage::create([
            'title' => 'Test Room A',
            'image_path' => 'assets/images/office.jpg',
            'category' => 'Office Interior',
            'order' => 1,
            'is_published' => true,
        ]);

        $response = $this->actingAs($admin)->get('/office-images');
        $response->assertStatus(200);
        $response->assertSee('Office Interior');
        $response->assertSee('All Categories');
    }

    public function test_admin_can_create_one_event_with_multiple_images_and_display_on_public_gallery(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $files = [];
        for ($i = 1; $i <= 5; $i++) {
            $files[] = UploadedFile::fake()->create("diwali_moment_{$i}.jpg", 120, 'image/jpeg');
        }

        $response = $this->actingAs($admin)->post('/office-images', [
            'create_event' => '1',
            'event_title' => 'Diwali Celebration 2026',
            'event_date' => '2026-10-20',
            'category' => 'Company Activities',
            'title' => 'Diwali Celebration 2026',
            'caption' => 'Festival lights and team celebration in Kanpur',
            'order' => 1,
            'is_published' => '1',
            'images' => $files,
        ]);

        $event = OfficeEvent::where('title', 'Diwali Celebration 2026')->first();
        $this->assertNotNull($event);
        $this->assertEquals(1, OfficeEvent::where('title', 'Diwali Celebration 2026')->count());
        $this->assertEquals(5, $event->images()->count());
        $response->assertRedirect(route('office-images.events.edit', $event));

        // Verify public gallery renders one cover card for the event with dynamic endpoint attributes
        $publicResponse = $this->get('/office-gallery');
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('Diwali Celebration 2026');
        $publicResponse->assertSee('5 Photos');
        $publicResponse->assertSee('data-event-id="' . $event->id . '"', false);
        $publicResponse->assertSee(route('frontend.office_gallery.event_images', $event), false);
        $publicResponse->assertSee('View Gallery');

        // Verify dynamic JSON endpoint returns only this event's 5 images
        $secondEvent = OfficeEvent::create([
            'title' => 'Other Event 2026',
            'category' => 'Company Activities',
            'is_published' => true,
        ]);
        OfficeImage::create([
            'office_event_id' => $secondEvent->id,
            'title' => 'Other Event Photo',
            'image_path' => 'assets/images/office.jpg',
            'category' => 'Company Activities',
            'is_published' => true,
        ]);

        $jsonResponse = $this->getJson(route('frontend.office_gallery.event_images', $event));
        $jsonResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'event' => [
                    'id' => $event->id,
                    'title' => 'Diwali Celebration 2026',
                ],
            ])
            ->assertJsonCount(5, 'images')
            ->assertDontSee('Other Event Photo');
    }

    public function test_admin_can_manage_event_add_more_images_and_delete_single_image_safely(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // First AJAX request creates the event and returns event_id
        $res1 = $this->actingAs($admin)->postJson('/office-images', [
            'create_event' => '1',
            'event_title' => 'Annual Hackathon 2026',
            'event_date' => '2026-11-15',
            'category' => 'Company Activities',
            'title' => 'Hackathon Kickoff',
            'is_published' => '1',
            'images' => [UploadedFile::fake()->create('hack1.png', 100, 'image/png')],
        ]);

        $res1->assertStatus(200)->assertJson(['success' => true]);
        $eventId = $res1->json('event_id');
        $this->assertNotNull($eventId);

        // Second AJAX request attaches to existing event_id
        $res2 = $this->actingAs($admin)->postJson('/office-images', [
            'office_event_id' => $eventId,
            'category' => 'Company Activities',
            'title' => 'Hackathon Demo',
            'is_published' => '1',
            'images' => [UploadedFile::fake()->create('hack2.webp', 100, 'image/webp')],
        ]);
        $res2->assertStatus(200)->assertJson(['success' => true, 'event_id' => $eventId]);

        $event = OfficeEvent::findOrFail($eventId);
        $this->assertEquals(2, $event->images()->count());

        // Update event metadata
        $this->actingAs($admin)->put(route('office-images.events.update', $event), [
            'title' => 'Annual Hackathon 2026 Updated',
            'category' => 'Team & People',
            'event_date' => '2026-11-16',
            'is_published' => '1',
        ])->assertRedirect(route('office-images.events.edit', $event));

        $event->refresh();
        $this->assertEquals('Annual Hackathon 2026 Updated', $event->title);
        $this->assertEquals('Team & People', $event->images()->first()->category);

        // Delete one individual image — event & other image must survive
        $firstImage = $event->images()->first();
        $this->actingAs($admin)->delete(route('office-images.destroy', $firstImage));
        $this->assertDatabaseHas('office_events', ['id' => $event->id]);
        $this->assertEquals(1, $event->images()->count());

        // Delete entire event — removes remaining child image too
        $this->actingAs($admin)->delete(route('office-images.events.destroy', $event))
            ->assertRedirect(route('office-images.index'));
        $this->assertDatabaseMissing('office_events', ['id' => $event->id]);
        $this->assertEquals(0, OfficeImage::where('office_event_id', $event->id)->count());
    }
}
