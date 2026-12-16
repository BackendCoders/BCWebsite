<?php

use App\Services\BlogContentFormatter;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TARGET_SLUG = 'what-is-erp-software-and-does-your-business-need-it';

    public function up(): void
    {
        if (! Schema::hasTable('blogs')) {
            return;
        }

        $blog = DB::table('blogs')
            ->where('slug', self::TARGET_SLUG)
            ->first();

        if (! $blog || ! is_string($blog->content) || $blog->content === '') {
            return;
        }

        // Normalize non-breaking spaces to regular spaces for reliable matching
        $content = str_replace(["\xC2\xA0", '&nbsp;'], ' ', $blog->content);

        // 1. Remove the repeated title H4 at the top of the article body
        $content = preg_replace(
            '~<h4\b[^>]*>\s*(?:<strong>)?\s*What Is ERP Software and Does Your Business Need It\?\s*(?:</strong>)?\s*</h4>~i',
            '',
            $content,
            1
        ) ?? $content;

        // 2. Promote top-level sections to H2
        $h2Replacements = [
            '~<h4\b[^>]*>\s*(?:<strong>)?\s*What Is ERP Software\?\s*(?:</strong>)?\s*</h4>~i'
                => '<h2>What Is ERP Software?</h2>',
            '~<h4\b[^>]*>\s*(?:<strong>)?\s*How Does ERP Software Work\?\s*(?:</strong>)?\s*</h4>~i'
                => '<h2>How Does ERP Software Work?</h2>',
            '~<h4\b[^>]*>\s*(?:<strong>)?\s*7 Signs Your Business Is Ready for ERP Software\s*(?:</strong>)?\s*</h4>~i'
                => '<h2>7 Signs Your Business Is Ready for ERP Software</h2>',
            '~<p\b[^>]*>\s*(?:<strong>)?\s*Tally vs Cloud ERP vs Custom ERP(?::\s*Which Should You Choose\?)?\s*(?:</strong>)?\s*</p>~i'
                => '<h2>Tally vs Cloud ERP vs Custom ERP</h2>',
            '~<h4\b[^>]*>\s*(?:<strong>)?\s*ERP Software Cost in India\s*(?:</strong>)?\s*</h4>~i'
                => '<h2>ERP Software Cost in India</h2>',
            '~<p\b[^>]*>\s*(?:<strong>)?\s*(?:Real Business )?Example:\s*A Textile (?:Company|Business) in Kanpur\s*(?:</strong>)?\s*</p>~i'
                => '<h2>Example: A Textile Business in Kanpur</h2>',
            '~<p\b[^>]*>\s*(?:<strong>)?\s*ERP Software and GST Compliance(?:\s+in India)?\s*(?:</strong>)?\s*</p>~i'
                => '<h2>ERP Software and GST Compliance</h2>',
            '~<p\b[^>]*>\s*(?:<strong>)?\s*How to Choose the Right ERP Software(?:\s+for Your Business)?\s*(?:</strong>)?\s*</p>~i'
                => '<h2>How to Choose the Right ERP Software</h2>',
        ];

        foreach ($h2Replacements as $pattern => $replacement) {
            $content = preg_replace($pattern, $replacement, $content) ?? $content;
        }

        // Split inline "Final Thoughts" lead-in paragraph into H2 + paragraph
        $content = preg_replace(
            '~<p\b[^>]*>\s*<strong>\s*Final Thoughts\s*</strong>\s*(.+?)</p>~is',
            '<h2>Final Thoughts</h2><p>$1</p>',
            $content
        ) ?? $content;

        // 3. Convert Signs 1-6 (inline bold lead-ins) and Sign 7 (H4) into H3
        $signs = [
            '1. You Use Too Many Excel Sheets',
            "2. You Don't Know Your Current Stock",
            '3. Your Teams Work in Separate Systems',
            '4. Reports Take Too Much Time',
            '5. You Frequently Make Billing or Data Entry Mistakes',
            '6. Your Business Is Growing',
        ];

        foreach ($signs as $signTitle) {
            $quoted = preg_quote($signTitle, '~');
            $content = preg_replace(
                '~<p\b[^>]*>\s*<strong>\s*'.$quoted.'\s*</strong>\s*(.+?)</p>~is',
                '<h3>'.$signTitle.'</h3><p>$1</p>',
                $content
            ) ?? $content;
        }

        $content = preg_replace(
            '~<h4\b[^>]*>\s*(?:<strong>)?\s*7\. You Want Better Control Over Your Business\s*(?:</strong>)?\s*</h4>~i',
            '<h3>7. You Want Better Control Over Your Business</h3>',
            $content
        ) ?? $content;

        // 4. Convert Tally / Cloud ERP / Custom ERP options into H3
        $content = preg_replace(
            '~<p\b[^>]*>\s*<strong>\s*1\.\s*Tally or Accounting Software\s*</strong>\s*(.+?)</p>~is',
            '<h3>Tally or accounting software</h3><p>$1</p>',
            $content
        ) ?? $content;

        $content = preg_replace(
            '~<p\b[^>]*>\s*<strong>\s*2\.\s*Cloud ERP Software\s*</strong>\s*</p>~i',
            '<h3>Cloud ERP</h3>',
            $content
        ) ?? $content;

        $content = preg_replace(
            '~<p\b[^>]*>\s*<strong>\s*3\.\s*Custom ERP Software\s*</strong>\s*</p>~i',
            '<h3>Custom ERP</h3>',
            $content
        ) ?? $content;

        $formatted = app(BlogContentFormatter::class)->format(
            $content,
            (string) ($blog->title ?? ''),
            $blog->meta_keywords ?? null
        );

        DB::table('blogs')
            ->where('id', $blog->id)
            ->update([
                'content' => $formatted['content'],
                'table_of_contents' => json_encode($formatted['table_of_contents']),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Heading hierarchy remediation is intentionally non-destructive on rollback.
    }
};
