<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blogs')) {
            return;
        }

        $targets = [
            'how-seo-services-in-kanpur-help-businesses-grow-online' => '<p>Looking to grow your organic visibility with a transparent strategy? Explore our <a href="/seo">SEO Services in Kanpur</a> to review technical audits, local search optimization, and monthly reporting plans.</p>',
            'seo-vs-google-ads-which-is-better-for-your-business-in-india' => '<p>If you are planning long-term organic customer acquisition alongside paid campaigns, partner with a <a href="/seo">Professional SEO Company in Kanpur</a> for structured keyword mapping and sustainable growth.</p>',
            'how-website-speed-and-technical-seo-work-together' => '<p>Need help resolving Core Web Vitals, crawlability, or indexing bottlenecks? Discover our <a href="/seo">SEO Solutions for Businesses</a> built around clean technical architecture.</p>',
            'common-technical-seo-issues-in-business-websites' => '<p>Want a comprehensive technical review of your website? Explore our <a href="/seo">SEO Services in Kanpur</a> for a structured site audit and prioritized implementation roadmap.</p>',
        ];

        foreach ($targets as $slug => $calloutHtml) {
            $blog = DB::table('blogs')->where('slug', $slug)->first();
            if (! $blog) {
                continue;
            }

            $content = (string) ($blog->content ?? '');
            if (str_contains($content, 'href="/seo"') || str_contains($content, 'href="https://backendcodersindia.com/seo"')) {
                continue;
            }

            DB::table('blogs')->where('id', $blog->id)->update([
                'content' => $content . "\n" . $calloutHtml,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Intentionally non-destructive.
    }
};
