<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const BLOG_SLUG = 'how-to-choose-a-website-development-company';
    private const NEW_BLOG_TITLE = 'How to Choose a Website Developer: A 10-Point Checklist';
    private const NEW_BLOG_META_TITLE = 'How to Choose a Website Developer: A 10-Point Checklist | Backend Coders India';
    private const NEW_BLOG_META_DESC = 'A practical 10-point checklist for choosing the right website developer. Compare portfolios, code ownership, technical architecture, pricing, and post-launch support.';
    private const CONTEXTUAL_LINK_HTML = '<p>If you are ready to move from evaluation to execution and want a dependable <a href="https://backendcodersindia.com/page/website-design-development">website development company in Kanpur</a>, explore our service packages, development process, and recent client projects.</p>';

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', self::BLOG_SLUG)->first();
        if ($blog) {
            $content = (string) ($blog->content ?? '');
            if (! str_contains($content, '/page/website-design-development')) {
                $content = rtrim($content) . "\n" . self::CONTEXTUAL_LINK_HTML;
            }

            DB::table('blogs')
                ->where('id', $blog->id)
                ->update([
                    'title' => self::NEW_BLOG_TITLE,
                    'meta_title' => self::NEW_BLOG_META_TITLE,
                    'meta_description' => self::NEW_BLOG_META_DESC,
                    'content' => $content,
                    'updated_at' => now(),
                ]);
        }

        if (DB::table('pages')->where('slug', 'website-design-development')->exists()) {
            DB::table('pages')
                ->where('slug', 'website-design-development')
                ->update([
                    'title' => 'Website Design and Development Company in Kanpur',
                    'meta_title' => 'Website Design and Development Company in Kanpur | Backend Coders India',
                    'meta_description' => 'Looking for a website development company in Kanpur? Backend Coders India builds professional, responsive and SEO-friendly business websites tailored to your requirements.',
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        $blog = DB::table('blogs')->where('slug', self::BLOG_SLUG)->first();
        if ($blog) {
            $content = str_replace("\n" . self::CONTEXTUAL_LINK_HTML, '', (string) ($blog->content ?? ''));
            $content = str_replace(self::CONTEXTUAL_LINK_HTML, '', $content);

            DB::table('blogs')
                ->where('id', $blog->id)
                ->update([
                    'title' => 'How to Choose a Web Development Company in Kanpur: 10-Point Checklist',
                    'meta_title' => 'How to Choose a Web Development Company in Kanpur: 10-Point Checklist | Backend Coders India',
                    'meta_description' => 'A practical 10-point checklist for evaluating web development companies in Kanpur. Compare portfolios, code ownership, technical architecture, pricing, and SLAs.',
                    'content' => $content,
                    'updated_at' => now(),
                ]);
        }
    }
};
