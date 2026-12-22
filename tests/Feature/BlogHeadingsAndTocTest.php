<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogHeadingsAndTocTest extends TestCase
{
    use RefreshDatabase;

    public function test_heading_ids_are_generated_and_duplicate_title_headings_including_h4_are_removed(): void
    {
        $erp = Blog::updateOrCreate(
            ['slug' => 'what-is-erp-software-and-does-your-business-need-it'],
            [
                'title' => 'What Is ERP Software and Does Your Business Need It?',
                'content' => '<h4>What Is ERP Software and Does Your Business Need It?</h4><h4>What Is ERP Software?</h4><p>Intro.</p><h4>7 Signs Your Business Is Ready for ERP Software</h4><p><strong>1. You Use Too Many Excel Sheets</strong></p><p>Details.</p><h4>ERP Software Cost in India</h4><p>Cost details.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ]
        );

        $ads = Blog::updateOrCreate(
            ['slug' => 'seo-vs-google-ads-which-is-better-for-your-business-in-india'],
            [
                'title' => 'SEO vs Google Ads: Which Is Better for Your Business in India?',
                'content' => '<h3>SEO vs Google Ads: Which Is Better for Your Business in India?</h3><h4>What Is SEO?</h4><p>SEO details.</p><h4>What Are Google Ads?</h4><p>Ads details.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ]
        );

        $cost = Blog::updateOrCreate(
            ['slug' => 'website-development-cost-india-2026'],
            [
                'title' => 'Website Development Cost in India (2026)',
                'content' => '<h2>Website Development Cost in India: At a Glance</h2><p>What Factors Affect Website Development Cost in India?</p><p>What Backend Coders India Charges for Website Development</p>',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ]
        );

        $migration = require database_path('migrations/2026_12_22_000006_normalize_blog_headings_for_toc.php');
        $migration->up();

        $erp->refresh();
        $tocTitles = array_column($erp->table_of_contents_items, 'title');
        $this->assertNotContains('What Is ERP Software and Does Your Business Need It?', $tocTitles);
        $this->assertContains('What Is ERP Software?', $tocTitles);
        $this->assertContains('7 Signs Your Business Is Ready for ERP Software', $tocTitles);
        $this->assertContains('1. You Use Too Many Excel Sheets', $tocTitles);
        $this->assertContains('ERP Software Cost in India', $tocTitles);

        $rErp = $this->get('/blog/what-is-erp-software-and-does-your-business-need-it');
        $rErp->assertOk();
        $rErp->assertSee('id="what-is-erp-software"', false);
        $rErp->assertSee('href="#what-is-erp-software"', false);

        $rAds = $this->get('/blog/seo-vs-google-ads-which-is-better-for-your-business-in-india');
        $rAds->assertOk();
        $rAds->assertSee('id="what-is-seo"', false);
        $rAds->assertSee('href="#what-is-seo"', false);
        $rAds->assertSee('id="what-are-google-ads"', false);

        $rCost = $this->get('/blog/website-development-cost-india-2026');
        $rCost->assertOk();
        $rCost->assertSee('id="what-factors-affect-website-development-cost-in-india"', false);
        $rCost->assertSee('id="what-backend-coders-india-charges-for-website-development"', false);
    }
}
