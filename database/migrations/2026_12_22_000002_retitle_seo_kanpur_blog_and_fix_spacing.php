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
            ->where('slug', 'how-seo-services-in-kanpur-help-businesses-grow-online')
            ->first(['id', 'title', 'meta_title', 'meta_description', 'content']);

        if (! $blog) {
            return;
        }

        $content = (string) ($blog->content ?? '');

        // Fix run-together words in the article body while preserving meaning and structure.
        $spacingFixes = [
            'needto' => 'need to',
            'andconsistent' => 'and consistent',
            'ofpromises' => 'of promises',
            'orwebsite' => 'or website',
            'activitiesinclude' => 'activities include',
            'publishinformative' => 'publish informative',
            'onother' => 'on other',
            'callsto' => 'calls to',
            'audiencecan' => 'audience can',
        ];
        $content = str_replace(array_keys($spacingFixes), array_values($spacingFixes), $content);

        // Clean internal /seo link attributes (remove unnecessary rel/target on internal link)
        $content = preg_replace(
            '/<a\s+href="https?:\/\/(?:www\.)?backendcodersindia\.com\/seo"[^>]*>(SEO services in Kanpur)<\/a>/iu',
            '<a href="https://backendcodersindia.com/seo">$1</a>',
            $content
        ) ?? $content;

        // If no internal link to /seo exists yet, link the first "SEO services in Kanpur" occurrence.
        if (! preg_match('/href="[^"]*\/seo"/i', $content)) {
            $content = preg_replace(
                '/\b(SEO services in Kanpur)\b/u',
                '<a href="https://backendcodersindia.com/seo">$1</a>',
                $content,
                1
            ) ?? $content;
        }

        $updates = [
            'title' => 'How SEO Helps Kanpur Businesses Get More Enquiries',
            'meta_title' => 'How SEO Helps Kanpur Businesses Get More Enquiries',
            'meta_description' => 'How SEO works for Kanpur businesses: what it involves, how long it takes and what results to expect. A practical guide for local business owners.',
            'content' => $content,
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('blogs', 'content_updated_at')) {
            $updates['content_updated_at'] = now();
        }

        DB::table('blogs')->where('id', $blog->id)->update($updates);
    }

    public function down(): void
    {
        // Editorial SEO corrections are forward-only.
    }
};
