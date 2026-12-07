<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_gtm_once_and_guards_undefined_events(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $html = $response->getContent();

        $this->assertSame(1, substr_count($html, 'googletagmanager.com/gtm.js'));
        $this->assertSame(2, substr_count($html, 'GTM-WLWCJJ7N'));
        $this->assertStringContainsString('window.bciTrackEvent', $html);
        $this->assertStringContainsString("cleanName.toLowerCase() === 'undefined'", $html);
    }

    public function test_disabling_direct_ga4_measurement_id_prevents_duplicate_gtag_script_while_keeping_gtm(): void
    {
        config(['services.ga4.measurement_id' => '']);

        $response = $this->get('/');

        $response->assertOk();
        $html = $response->getContent();

        $this->assertStringNotContainsString('googletagmanager.com/gtag/js', $html);
        $this->assertSame(1, substr_count($html, 'googletagmanager.com/gtm.js'));
        $this->assertSame(2, substr_count($html, 'GTM-WLWCJJ7N'));
        $this->assertStringContainsString('window.dataLayer.push(Object.assign({ event: cleanName }', $html);
    }
}
