<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuNavigationUrlsTest extends TestCase
{
    use RefreshDatabase;

    public function test_desktop_and_mobile_menus_map_legacy_meta_and_content_marketing_slugs_to_canonical_urls(): void
    {
        $metaPage = Page::create([
            'title' => 'Meta Ads',
            'slug' => 'meta',
            'is_index' => true,
        ]);

        $contentPage = Page::create([
            'title' => 'Content Marketing',
            'slug' => 'content-marketing-to-rank-on-google',
            'is_index' => true,
        ]);

        MenuItem::create([
            'title' => 'Meta Ads',
            'page_id' => $metaPage->id,
            'type' => MenuItem::TYPE_DIGITAL,
            'order' => 1,
            'is_active' => true,
        ]);

        MenuItem::create([
            'title' => 'Content Marketing',
            'page_id' => $contentPage->id,
            'type' => MenuItem::TYPE_DIGITAL,
            'order' => 2,
            'is_active' => true,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();
        $this->assertEquals(2, substr_count($html, '/page/meta-ads"'));
        $this->assertEquals(2, substr_count($html, '/page/content-marketing"'));
        $this->assertStringNotContainsString('/page/meta"', $html);
        $this->assertStringNotContainsString('/page/content-marketing-to-rank-on-google"', $html);

        $this->get('/page/meta-ads')->assertStatus(200);
        $this->get('/page/content-marketing')->assertStatus(200);
    }
}
