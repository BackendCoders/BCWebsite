<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpPosSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_contact_link_to_erp_pos_service_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('https://backendcodersindia.com/page/erp-pos-software', false)
            ->assertSee('CRM &amp; ERP software company in Kanpur', false);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('https://backendcodersindia.com/page/erp-pos-software', false)
            ->assertSee('CRM &amp; ERP software company in Kanpur', false);
    }

    public function test_erp_pos_service_page_seo_metadata_schema_and_sitemap(): void
    {
        Page::create([
            'title' => 'CRM & ERP Software Development Company in Kanpur',
            'slug' => 'erp-pos-software',
            'is_index' => 1,
        ]);

        $response = $this->get('/page/erp-pos-software');

        $response->assertOk()
            ->assertSee('<title>CRM &amp; ERP Software Company in Kanpur | Backend Coders India</title>', false)
            ->assertSee('CRM &amp; ERP Software Development Company in Kanpur', false)
            ->assertSee('<link rel="canonical" href="https://backendcodersindia.com/page/erp-pos-software">', false)
            ->assertSee('"@type": "Service"', false)
            ->assertSee('"@type": "BreadcrumbList"', false);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('https://backendcodersindia.com/page/erp-pos-software', false)
            ->assertSee('https://backendcodersindia.com/contact', false);
    }
}
