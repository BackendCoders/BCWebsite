<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpSeoCtrTest extends TestCase
{
    use RefreshDatabase;

    public function test_erp_pos_page_renders_optimized_title_meta_description_and_canonical(): void
    {
        $response = $this->get('/page/erp-pos-software');
        $response->assertStatus(200);

        $html = $response->getContent();
        $this->assertEquals(1, substr_count($html, '<title>'));
        $this->assertStringContainsString('<title>CRM &amp; ERP Software Company in Kanpur, India | Backend Coders</title>', $html);
        $this->assertStringContainsString('Looking for a CRM &amp; ERP Software Company in Kanpur? Simplify business operations with GST billing, inventory management and sales tracking. Request a free demo!', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://backendcodersindia.com/page/erp-pos-software">', $html);
        $this->assertStringContainsString('CRM &amp; ERP Software Company in Kanpur, India', $html);
        $this->assertStringContainsString('Request a Free Demo', $html);
    }
}
