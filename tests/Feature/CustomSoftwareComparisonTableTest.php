<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Services\BlogContentFormatter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomSoftwareComparisonTableTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_converts_code_block_table_and_removes_old_comparison_image(): void
    {
        $category = Category::create([
            'name' => 'Software Development',
            'slug' => 'software-development',
        ]);

        $rawTableHtml = '<div style="width:100%; overflow-x:auto; margin:24px 0; border:1px solid #dbe4f0; border-radius:12px; box-shadow:0 4px 16px rgba(15,40,80,0.08);">'
            .'<table style="width:100%; min-width:720px; border-collapse:collapse; font-family:Arial,Helvetica,sans-serif; font-size:16px; line-height:1.6; color:#172554; background:#ffffff; text-align:left;">'
            .'<caption style="padding:14px 16px; font-size:18px; font-weight:700; color:#102c59; text-align:left; background:#f1f5fb;">Custom Software vs Off-the-Shelf: 9 Important Differences</caption>'
            .'<thead><tr>'
            .'<th scope="col" style="width:27%; padding:16px; background:#0759b5; color:#ffffff; border:1px solid #d5e3f5; font-size:17px; font-weight:700;">Factor</th>'
            .'<th scope="col" style="width:36.5%; padding:16px; background:#087de0; color:#ffffff; border:1px solid #d5e3f5; font-size:17px; font-weight:700;">Off-the-Shelf Software</th>'
            .'<th scope="col" style="width:36.5%; padding:16px; background:#082d60; color:#ffffff; border:1px solid #d5e3f5; font-size:17px; font-weight:700;">Custom Software</th>'
            .'</tr></thead><tbody>';

        for ($i = 1; $i <= 9; $i++) {
            $bg = $i % 2 === 1 ? '#eff6ff' : '#ffffff';
            $rawTableHtml .= '<tr style="background:'.$bg.';">'
                .'<th scope="row" style="padding:14px 16px; border:1px solid #dbeafe; font-weight:700;">'.$i.'. Factor '.$i.'</th>'
                .'<td style="padding:14px 16px; border:1px solid #dbeafe;">Off-the-shelf '.$i.'</td>'
                .'<td style="padding:14px 16px; border:1px solid #dbeafe;">Custom '.$i.'</td>'
                .'</tr>';
        }
        $rawTableHtml .= '</tbody></table></div>';

        $escaped = htmlspecialchars($rawTableHtml, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $targetBlog = Blog::create([
            'category_id' => $category->id,
            'title' => 'Custom Software vs Off-the-Shelf: Which Is Better for Your Business?',
            'slug' => 'custom-software-vs-off-the-shelf-which-is-better-for-your-business',
            'content' => '<h4><strong>Custom Software vs Off-the-Shelf: 9 Important Differences</strong></h4>'
                .'<pre class="ql-syntax">'.$escaped.'</pre>'
                .'<p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1794828603_rPR0EON4u5.png" alt="Custom Software vs Off the Shelf 9 Important Differences" loading="lazy" decoding="async">Neither option is automatically better.</p>'
                .'<p><img src="https://backendcodersindia.com/blog-images/blogs/editor_1794829350_pLICqBhHZ6.png" alt="Five year cost" loading="lazy" decoding="async"></p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $codeBlog = Blog::create([
            'category_id' => $category->id,
            'title' => 'PHP Code Example Post',
            'slug' => 'php-code-example-post',
            'content' => '<p>Example:</p><pre class="ql-syntax">&lt;?php echo "hello"; ?&gt;</pre>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_16_000002_fix_custom_software_comparison_table.php');
        $migration->up();

        $targetBlog->refresh();
        $codeBlog->refresh();

        $this->assertStringNotContainsString('<pre class="ql-syntax">', $targetBlog->content);
        $this->assertStringNotContainsString('&lt;table', $targetBlog->content);
        $this->assertStringNotContainsString('editor_1794828603_rPR0EON4u5.png', $targetBlog->content);
        $this->assertStringContainsString('editor_1794829350_pLICqBhHZ6.png', $targetBlog->content);
        $this->assertStringContainsString('<table', $targetBlog->content);
        $this->assertStringContainsString('background: #0759b5', $targetBlog->content);
        $this->assertSame(9, substr_count($targetBlog->content, '<th scope="row"'));

        // Unrelated blog post's programming code block remains untouched
        $this->assertStringContainsString('<pre class="ql-syntax">', $codeBlog->content);

        // Live detail page renders the table properly
        $response = $this->get('/blog/' . $targetBlog->slug);
        $response->assertStatus(200);
        $response->assertSee('1. Factor 1', false);
        $response->assertSee('9. Factor 9', false);
        $response->assertDontSee('editor_1794828603_rPR0EON4u5.png', false);
    }

    public function test_formatter_preserves_safe_table_backgrounds_and_blocks_unsafe_background_urls(): void
    {
        $formatter = new BlogContentFormatter();
        $res = $formatter->format(
            '<div style="box-shadow:0 4px 16px rgba(15,40,80,0.08)"><table style="background:#ffffff"><thead><tr>'
            .'<th scope="col" style="background:#0759b5;color:#ffffff">Factor</th>'
            .'<th scope="col" style="background:url(https://evil.invalid/x.png);color:#ffffff">Unsafe</th>'
            .'</tr></thead></table></div><pre class="ql-syntax">&lt;div&gt;code snippet&lt;/div&gt;</pre>',
            'Test'
        );

        $this->assertStringContainsString('box-shadow: 0 4px 16px rgba(15,40,80,0.08)', $res['content']);
        $this->assertStringContainsString('background: #0759b5', $res['content']);
        $this->assertStringNotContainsString('evil.invalid', $res['content']);
        $this->assertStringContainsString('<pre class="ql-syntax">&lt;div&gt;code snippet&lt;/div&gt;</pre>', $res['content']);
    }
}
