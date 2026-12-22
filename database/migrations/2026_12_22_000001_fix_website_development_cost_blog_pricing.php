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

        $blog = DB::table('blogs')
            ->where('slug', 'website-development-cost-india-2026')
            ->first(['id', 'content']);

        if (! $blog || ! is_string($blog->content) || $blog->content === '') {
            return;
        }

        $content = $blog->content;
        $marketLabel = '<p><strong>Typical market ranges in India (not our prices)</strong></p>';

        // 1. Add the market-range disclaimer above the market pricing table/graphic if not already present.
        if (! str_contains($content, 'Typical market ranges in India (not our prices)')) {
            if (preg_match('/<h2[^>]*id="website-development-cost-in-india-at-a-glance"[^>]*>.*?<\/h2>/is', $content)) {
                $content = preg_replace(
                    '/(<h2[^>]*id="website-development-cost-in-india-at-a-glance"[^>]*>.*?<\/h2>)/is',
                    '$1' . $marketLabel,
                    $content,
                    1
                ) ?? $content;
            } elseif (str_contains($content, '<table')) {
                $content = preg_replace(
                    '/(<table\b)/i',
                    $marketLabel . '$1',
                    $content,
                    1
                ) ?? $content;
            }
        }

        // 2. Replace the outdated company pricing paragraphs under "What Backend Coders India Charges for Website Development".
        $approvedParagraph = '<p>Our website packages are listed openly: ₹7,999 (Basic Plan, Starter Business: a landing page for local businesses and professionals), ₹15,999 (Standard Plan, Growth Business: a complete multi-page business website with speed and SEO setup) and ₹24,999 (Premium Plan, Scale Business: portals, dynamic web apps and high-traffic sites). Larger custom builds are quoted after a free 30-minute discovery call, with scope, timeline and payment milestones in writing. <a href="https://backendcodersindia.com/packages">See what each package includes →</a></p>';

        $pattern = '/(<(?:p|h[2-4])[^>]*>\s*(?:<strong>)?\s*What Backend Coders India Charges for Website Development\s*(?:<\/strong>)?\s*<\/(?:p|h[2-4])>)\s*<p[^>]*>.*?₹20,000\s*[–-]\s*₹55,000.*?<\/p>(?:\s*<p[^>]*>.*?free 30-minute discovery call.*?<\/p>)?/isu';

        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, '$1' . $approvedParagraph, $content, 1) ?? $content;
        }

        if ($content !== $blog->content) {
            $updates = [
                'content' => $content,
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('blogs', 'content_updated_at')) {
                $updates['content_updated_at'] = now();
            }

            DB::table('blogs')->where('id', $blog->id)->update($updates);
        }
    }

    public function down(): void
    {
        // Content corrections are forward-only to preserve editorial accuracy.
    }
};
