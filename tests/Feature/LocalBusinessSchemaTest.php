<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalBusinessSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitewide_schema_contains_maps_cid_numeric_geo_and_optional_legal_name(): void
    {
        config(['services.google_business.legal_name' => 'Verified Registered Legal Name']);

        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();
        $this->assertEquals(1, substr_count($html, '"@type": "ProfessionalService"'));
        $this->assertStringContainsString('"hasMap": "https://maps.google.com/maps?cid=16208064945283098719"', $html);
        $this->assertStringContainsString('"latitude": 26.4203', $html);
        $this->assertStringContainsString('"longitude": 80.3724', $html);
        $this->assertStringContainsString('"legalName": "Verified Registered Legal Name"', $html);
        $this->assertStringContainsString('https://www.linkedin.com/company/backendcodersindia/', $html);
        $this->assertStringContainsString('https://maps.google.com/maps?cid=16208064945283098719', $html);
    }
}
