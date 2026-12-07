<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoogleReviewWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_footer_and_contact_page_show_google_review_cta(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('https://g.page/r/CV9oD5gxne7gEBM/review', false)
            ->assertSee('Share Your Experience on Google');

        $this->get('/contact')
            ->assertOk()
            ->assertSee('https://g.page/r/CV9oD5gxne7gEBM/review', false)
            ->assertSee('Share Your Experience on Google');
    }

    public function test_admin_can_manage_review_workflow_whatsapp_email_and_prevent_duplicates(): void
    {
        $admin = User::factory()->create();
        $contact = Contact::create([
            'first_name' => 'Rahul',
            'last_name' => 'Verma',
            'email' => 'rahul@example.com',
            'phone' => '9876543210',
            'message' => 'Need a custom CRM web app.',
        ]);

        $this->actingAs($admin)
            ->post(route('contacts.review-status', $contact), [
                'project_name' => 'Custom CRM Web App',
                'project_completed_at' => '2026-12-01',
                'review_status' => 'eligible',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->get(route('contacts.show', $contact))
            ->assertOk()
            ->assertSee('https://wa.me/919876543210?text=', false)
            ->assertSee('mailto:rahul@example.com', false)
            ->assertSee('https://g.page/r/CV9oD5gxne7gEBM/review', false)
            ->assertSee('Hello Rahul Verma,');

        $this->actingAs($admin)
            ->post(route('contacts.review-requested', $contact))
            ->assertRedirect()
            ->assertSessionHas('success');

        $contact->refresh();
        $this->assertSame('request_sent', $contact->review_status);
        $this->assertNotNull($contact->review_requested_at);

        // Duplicate request prevented
        $this->actingAs($admin)
            ->post(route('contacts.review-requested', $contact))
            ->assertRedirect()
            ->assertSessionHas('info');
    }

    public function test_opt_out_blocks_invites_and_tracker_counts_only_verified_reviews(): void
    {
        $admin = User::factory()->create();
        $optedOutContact = Contact::create([
            'first_name' => 'Neha',
            'last_name' => 'Gupta',
            'email' => 'neha@example.com',
            'phone' => '9123456789',
            'message' => 'Website enquiry',
            'review_status' => 'opted_out',
            'review_opted_out' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('contacts.review-requested', $optedOutContact))
            ->assertRedirect()
            ->assertSessionHas('info');

        $this->actingAs($admin)
            ->get(route('contacts.show', $optedOutContact))
            ->assertOk()
            ->assertSee('This client has opted out of review invitations.')
            ->assertDontSee('Send via WhatsApp');

        // Verified review recorded manually
        $verifiedClient = Contact::create([
            'first_name' => 'Amit',
            'last_name' => 'Mishra',
            'email' => 'amit@example.com',
            'phone' => '9988776655',
            'message' => 'ERP software',
            'review_status' => 'request_sent',
            'review_requested_at' => now()->subDays(2),
        ]);

        $this->actingAs($admin)
            ->post(route('contacts.review-status', $verifiedClient), [
                'review_status' => 'review_received',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->get(route('reviews.index'))
            ->assertOk()
            ->assertSee('Reviews This Month')
            ->assertSee('Amit Mishra');
    }
}
