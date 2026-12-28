<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicalStoreUpPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_medical_store_up_page_renders_with_layout_packages_faqs_and_schema(): void
    {
        $response = $this->get('/medical-store-website-up');
        $response->assertOk();

        $response->assertSee('<title>Medical Store Website in UP | Counter QR &amp; Weekly Stock</title>', false);
        $response->assertSee('<link rel="canonical" href="https://backendcodersindia.com/medical-store-website-up">', false);
        $response->assertSee('Medical store website in Uttar Pradesh with counter QR code');
        $response->assertSee('लाइसेंस, फार्मासिस्ट और साप्ताहिक स्टॉक, सब एक वेबसाइट पर।');

        // Packages
        $response->assertSee('Dukaan Start');
        $response->assertSee('₹4,999');
        $response->assertSee('Dukaan Grow');
        $response->assertSee('₹9,999');
        $response->assertSee('Hospital Pharmacy');
        $response->assertSee('₹17,999');

        // Private-company disclaimer
        $response->assertSee('We are a private company. We are not part of FSDA or any government department. Pictures show sample data.');

        // Schema blocks
        $response->assertSee('"@type": "Service"', false);
        $response->assertSee('"@type": "FAQPage"', false);
        $response->assertSee('"@type": "BreadcrumbList"', false);
    }
}
