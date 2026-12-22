<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivacyPolicyAndConsentTest extends TestCase
{
    use RefreshDatabase;

    public function test_privacy_policy_displays_your_rights_and_verified_privacy_contact(): void
    {
        $response = $this->get('/privacy-policy');
        $response->assertOk();

        $response->assertSee('<link rel="canonical" href="https://backendcodersindia.com/privacy-policy">', false);
        $response->assertSee('Your rights');
        $response->assertSee('Tell you what personal data we hold about you and how we use it.');
        $response->assertSee('Correct or update inaccurate data.');
        $response->assertSee('Delete your data, where we no longer need it or where you withdraw consent, subject to applicable legal obligations and exceptions.');
        $response->assertSee('Stop optional analytics at any time using the');

        $response->assertSee('How to contact us about your data');
        $response->assertSee('mailto:info@backendcodersindia.com?subject=Privacy%20request', false);
        $response->assertSee('11/42 Krishna Nagar');
        $response->assertSee('Kanpur, Uttar Pradesh 208007');
        $response->assertSee('Ravindra Verma, Founder and CEO');

        // Ensure no placeholder tokens remain
        $response->assertDontSee('[VERIFIED');
        $response->assertDontSee('[LEGALLY');
    }

    public function test_footer_privacy_settings_button_renders_across_key_pages(): void
    {
        foreach (['/', '/blog', '/seo', '/packages', '/contact', '/privacy-policy'] as $path) {
            $response = $this->get($path);
            $response->assertOk();
            $response->assertSee('data-open-tracking-consent', false);
            $response->assertSee('Privacy settings');
        }
    }

    public function test_ga4_consent_state_respects_tracking_cookie(): void
    {
        $defaultResponse = $this->get('/privacy-policy');
        $defaultResponse->assertOk();
        $defaultResponse->assertSee('var hasAnalyticsConsent = false;', false);

        $deniedResponse = $this->withCookie('bc_tracking_consent', 'denied')->get('/privacy-policy');
        $deniedResponse->assertOk();
        $deniedResponse->assertSee('var hasAnalyticsConsent = false;', false);

        $acceptedResponse = $this->withUnencryptedCookie('bc_tracking_consent', 'accepted')->get('/privacy-policy');
        $acceptedResponse->assertOk();
        $acceptedResponse->assertSee('var hasAnalyticsConsent = true;', false);
    }
}
