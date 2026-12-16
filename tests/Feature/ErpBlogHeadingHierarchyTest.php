<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpBlogHeadingHierarchyTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_normalizes_erp_blog_headings_to_proper_h2_and_h3_hierarchy(): void
    {
        $category = Category::create([
            'name' => 'ERP Software',
            'slug' => 'erp-software',
        ]);

        $rawContent = '<h4><strong>What Is ERP Software and Does Your Business Need It?</strong></h4>'
            .'<h4><strong>What Is ERP Software?</strong></h4><p>ERP overview.</p>'
            .'<h4><strong>How Does ERP Software Work?</strong></h4><p>How it works.</p>'
            .'<h4>7 Signs Your Business Is Ready for ERP Software</h4>'
            ."<p><strong>1. You Use Too Many Excel Sheets\xC2\xA0</strong> If your team maintains separate Excel files...</p>"
            ."<p><strong>2. You Don't Know Your Current Stock\xC2\xA0</strong> If you cannot quickly answer questions...</p>"
            ."<p><strong>3. Your Teams Work in Separate Systems</strong>\xC2\xA0When sales, accounts...</p>"
            ."<p><strong>4. Reports Take Too Much Time</strong>\xC2\xA0If preparing monthly sales reports...</p>"
            ."<p><strong>5. You Frequently Make Billing or Data Entry Mistakes</strong>\xC2\xA0Manual data entry...</p>"
            ."<p><strong>6. Your Business Is Growing</strong>\xC2\xA0When your business has more customers...</p>"
            .'<h4><strong>7. You Want Better Control Over Your Business</strong></h4><p>Business owners often want answers.</p>'
            .'<p>Tally vs Cloud ERP vs Custom ERP: Which Should You Choose?</p>'
            .'<p><strong>1. Tally or Accounting Software</strong> Tally is a popular choice for businesses.</p>'
            .'<p><strong>2. Cloud ERP Software</strong></p><p>Cloud ERP is software hosted online.</p>'
            .'<p><strong>3. Custom ERP Software</strong></p><p>Custom ERP software is designed around your processes.</p>'
            .'<h4><strong>ERP Software Cost in India</strong></h4><p>ERP costs depend on the software.</p>'
            .'<p>Real Business Example: A Textile Company in Kanpur</p><p>Textile example text.</p>'
            .'<p>ERP Software and GST Compliance in India</p><p>GST details.</p>'
            .'<p>How to Choose the Right ERP Software for Your Business</p><p>Checklist details.</p>'
            ."<p><strong>Final Thoughts\xC2\xA0</strong> ERP software can help businesses manage daily activities.</p>";

        $blog = Blog::create([
            'category_id' => $category->id,
            'title' => 'What Is ERP Software and Does Your Business Need It?',
            'slug' => 'what-is-erp-software-and-does-your-business-need-it',
            'content' => $rawContent,
            'is_published' => true,
            'published_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_16_000003_fix_erp_blog_heading_hierarchy.php');
        $migration->up();

        $blog->refresh();

        $this->assertStringNotContainsString('<h4><strong>What Is ERP Software and Does Your Business Need It?</strong></h4>', $blog->content);

        $expectedH2s = [
            'What Is ERP Software?',
            'How Does ERP Software Work?',
            '7 Signs Your Business Is Ready for ERP Software',
            'Tally vs Cloud ERP vs Custom ERP',
            'ERP Software Cost in India',
            'Example: A Textile Business in Kanpur',
            'ERP Software and GST Compliance',
            'How to Choose the Right ERP Software',
            'Final Thoughts',
        ];

        foreach ($expectedH2s as $heading) {
            $this->assertMatchesRegularExpression('/<h2\b[^>]*>'.preg_quote($heading, '/').'<\/h2>/', $blog->content);
        }

        $expectedH3s = [
            '1. You Use Too Many Excel Sheets',
            "2. You Don't Know Your Current Stock",
            '3. Your Teams Work in Separate Systems',
            '4. Reports Take Too Much Time',
            '5. You Frequently Make Billing or Data Entry Mistakes',
            '6. Your Business Is Growing',
            '7. You Want Better Control Over Your Business',
            'Tally or accounting software',
            'Cloud ERP',
            'Custom ERP',
        ];

        foreach ($expectedH3s as $subheading) {
            $this->assertMatchesRegularExpression('/<h3\b[^>]*>'.preg_quote($subheading, '/').'<\/h3>/', $blog->content);
        }

        // Body text split from inline bold headings remains intact
        $this->assertStringContainsString('If your team maintains separate Excel files...', $blog->content);
        $this->assertStringContainsString('Tally is a popular choice for businesses.', $blog->content);
        $this->assertStringContainsString('ERP software can help businesses manage daily activities.', $blog->content);

        // Table of contents regenerated cleanly
        $tocTitles = array_column($blog->table_of_contents ?? [], 'title');
        $this->assertContains('What Is ERP Software?', $tocTitles);
        $this->assertContains('Final Thoughts', $tocTitles);

        // Public page renders HTTP 200 with clean headings
        $response = $this->get('/blog/'.$blog->slug);
        $response->assertStatus(200);
        $response->assertSee('Example: A Textile Business in Kanpur', false);
    }
}
