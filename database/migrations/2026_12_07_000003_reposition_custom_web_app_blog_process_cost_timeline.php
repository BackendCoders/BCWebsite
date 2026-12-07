<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const BLOG_SLUG = 'custom-web-application-development-company-in-india-build-smarter-software-for-business-growth';
    private const NEW_TITLE = 'Custom Web Application Development: Process, Cost and Timeline';
    private const NEW_META_TITLE = 'Custom Web Application Development: Process, Cost and Timeline';
    private const NEW_META_DESC = 'Learn the custom web application development process, project stages, technology choices, cost factors, and typical delivery timelines in this practical guide.';

    private const EXTRA_SECTIONS_HTML = <<<'HTML'
<h2>Cost Factors in Custom Web Application Development</h2>
<p>The cost of building a custom web application depends on workflow complexity, user roles, third-party integrations (such as payment gateways, GST billing, or ERP connectors), and security requirements. Focused internal portals typically cost far less than multi-stage enterprise systems with automated approval pipelines and external APIs.</p>

<h2>Estimated Project Timelines by Scope</h2>
<p>Most custom web applications are delivered in milestones: discovery and database architecture (1–2 weeks), core module development and UI implementation (3–6 weeks), followed by QA testing, staging review, and production launch. A lean internal portal can launch in 3–4 weeks, while broader operational systems generally take 6–10 weeks.</p>

<p>When you are ready to move from planning to implementation with an experienced <a href="https://backendcodersindia.com/page/custom-web-applications">custom web application development company</a>, review our service capabilities, pricing tiers, and project scope.</p>
HTML;

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', self::BLOG_SLUG)->first();
        if (! $blog) {
            return;
        }

        $content = (string) ($blog->content ?? '');
        if (! str_contains($content, 'custom web application development company</a>')) {
            $anchor = '<h2>Helpful Technical Resources</h2>';
            if (str_contains($content, $anchor)) {
                $content = str_replace($anchor, self::EXTRA_SECTIONS_HTML . "\n\n" . $anchor, $content);
            } else {
                $content = rtrim($content) . "\n\n" . self::EXTRA_SECTIONS_HTML;
            }
        }

        DB::table('blogs')
            ->where('id', $blog->id)
            ->update([
                'title' => self::NEW_TITLE,
                'meta_title' => self::NEW_META_TITLE,
                'meta_description' => self::NEW_META_DESC,
                'content' => $content,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        $blog = DB::table('blogs')->where('slug', self::BLOG_SLUG)->first();
        if (! $blog) {
            return;
        }

        $content = str_replace(self::EXTRA_SECTIONS_HTML . "\n\n", '', (string) ($blog->content ?? ''));
        $content = str_replace("\n\n" . self::EXTRA_SECTIONS_HTML, '', $content);

        DB::table('blogs')
            ->where('id', $blog->id)
            ->update([
                'title' => 'Custom Web Application Development: Features, Benefits and How It Works',
                'meta_title' => 'Custom Web Application Development: Features, Benefits & How It Works',
                'meta_description' => 'Learn how custom web application development works, key features, business benefits, technology stack, and project stages in this informational guide.',
                'content' => $content,
                'updated_at' => now(),
            ]);
    }
};
