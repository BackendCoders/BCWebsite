<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceH1OptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_service_pages_render_single_h1_with_appropriate_kanpur_or_global_saas_targeting(): void
    {
        $expectations = [
            '/page/mobile-app-development' => 'Mobile App Development Company in Kanpur',
            '/page/erp-pos-software' => 'CRM &amp; ERP Software Company in Kanpur, India',
            '/page/ecommerce-development' => 'Ecommerce Website Development Company in Kanpur',
            '/page/api-development' => 'API Development Company in Kanpur',
            '/page/startup-mvp-development' => 'MVP Development Company in Kanpur',
            '/page/meta-ads' => 'Meta Ads Management Services',
            '/page/content-marketing' => 'Content Marketing Services',
            '/page/saas-development' => 'SaaS Product Development &amp; Engineering Services',
        ];

        foreach ($expectations as $url => $expectedH1) {
            $response = $this->get($url);
            $response->assertStatus(200);

            $html = $response->getContent();
            $this->assertEquals(1, substr_count($html, '<h1'), "Expected exactly 1 H1 on {$url}");
            $this->assertStringContainsString($expectedH1, $html, "Missing expected H1 on {$url}");
            $this->assertStringContainsString('<link rel="canonical" href="https://backendcodersindia.com' . $url . '">', $html);
        }

        // Verify Meta Ads and Content Marketing explicitly include Kanpur in their H1 block
        $this->assertStringContainsString('in Kanpur', $this->get('/page/meta-ads')->getContent());
        $this->assertStringContainsString('in Kanpur', $this->get('/page/content-marketing')->getContent());
    }
}
