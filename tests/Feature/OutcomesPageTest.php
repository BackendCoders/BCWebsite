<?php

namespace Tests\Feature;

use App\Models\GoogleReview;
use App\Models\GoogleReviewIntegration;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutcomesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_outcomes_page_renders_dynamic_projects_google_reviews_faq_schema_and_enquiry_form(): void
    {
        Project::create([
            'title' => 'Enterprise Textile ERP',
            'client_name' => 'Kanpur Textiles',
            'category' => 'ERP Software',
            'status' => 'Live',
            'technologies' => 'Laravel, MySQL, Tailwind',
            'description' => 'Custom inventory and GST billing ERP platform.',
            'is_featured' => true,
        ]);

        GoogleReviewIntegration::create([
            'display_enabled' => true,
            'average_rating' => 4.9,
            'review_count' => 12,
            'last_synced_at' => now(),
            'last_sync_status' => 'success',
        ]);

        GoogleReview::create([
            'google_review_id' => 'out-rev-1',
            'reviewer_name' => 'Ankit Gupta',
            'rating' => 5,
            'comment' => 'Great custom software delivery.',
            'review_created_at' => now(),
        ]);

        $response = $this->get('/outcomes');
        $response->assertStatus(200);
        $response->assertSee('Real Teams.', false);
        $response->assertSee('Enterprise Textile ERP', false);
        $response->assertSee('Ankit Gupta', false);
        $response->assertSee('"@type": "FAQPage"', false);
        $response->assertSee('Request Callback', false);
        $response->assertSee('<link rel="canonical" href="https://backendcodersindia.com/outcomes">', false);
        $this->assertNotNull(session('contact_captcha.answer'));

        // Homepage remains HTTP 200
        $this->get('/')->assertStatus(200);
    }

    public function test_outcomes_enquiry_form_validates_captcha_and_stores_contact_lead(): void
    {
        $this->get('/outcomes')->assertStatus(200);
        $answer = (string) session('contact_captcha.answer');

        // Invalid CAPTCHA returns 422 JSON
        $bad = $this->postJson(route('contact.send'), [
            'first_name' => 'Neha Tiwari',
            'email' => 'neha@example.com',
            'phone' => '+91 9876543210',
            'selected_plan' => 'Custom Web Applications',
            'message' => 'Need a Laravel portal.',
            'captcha' => '999',
        ]);
        $bad->assertStatus(422)->assertJson(['success' => false]);

        // Refresh session CAPTCHA and submit valid enquiry
        $this->get('/outcomes')->assertStatus(200);
        $answer = (string) session('contact_captcha.answer');

        $ok = $this->postJson(route('contact.send'), [
            'first_name' => 'Neha Tiwari',
            'email' => 'neha@example.com',
            'phone' => '+91 9876543210',
            'selected_plan' => 'Custom Web Applications',
            'message' => 'Need a Laravel portal.',
            'captcha' => $answer,
        ]);
        $ok->assertStatus(200)->assertJson(['success' => true]);

        $this->assertDatabaseHas('contacts', [
            'first_name' => 'Neha Tiwari',
            'email' => 'neha@example.com',
        ]);
    }
}
