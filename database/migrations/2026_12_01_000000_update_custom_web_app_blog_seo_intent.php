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

        $slug = 'custom-web-application-development-company-in-india-build-smarter-software-for-business-growth';
        $blog = DB::table('blogs')->where('slug', $slug)->first();

        if (! $blog) {
            return;
        }

        $newTitle = 'Custom Web Application Development: Features, Benefits and How It Works';
        $newMetaTitle = 'Custom Web Application Development: Features, Benefits & How It Works';
        $newMetaDesc = 'Learn how custom web application development works, key features, business benefits, technology stack, and project stages in this informational guide.';
        $newExcerpt = 'A practical guide to custom web application development—covering core features, business benefits, technology stack, and how the process works.';

        $content = (string) ($blog->content ?? '');

        // Replace competing commercial "company in India" headings/phrases with informational wording
        $replacements = [
            'Custom Web Application Development Company in India – Tailored Solutions That Scale With Your Business'
                => 'Custom Web Application Development: Features, Benefits and How It Works',
            'Custom Web Application Development Company in India - Tailored Solutions That Scale With Your Business'
                => 'Custom Web Application Development: Features, Benefits and How It Works',
            'custom web application development company in India'
                => 'custom web application development',
            'Custom Web Application Development Company in India'
                => 'Custom Web Application Development',
            'web application development company in Kanpur'
                => 'custom web application architecture',
        ];

        $updatedContent = str_ireplace(
            array_keys($replacements),
            array_values($replacements),
            $content
        );

        // Add contextual internal link to the commercial service page if not already present
        if (! str_contains($updatedContent, '/page/custom-web-applications')) {
            $contextualCallout = '<p>Ready to implement a tailored system for your team? <a href="/page/custom-web-applications">Explore our custom web application development services</a> to review architecture options, timelines, and project scope.</p>';
            $updatedContent .= "\n" . $contextualCallout;
        }

        $updateData = [
            'title' => $newTitle,
            'meta_title' => $newMetaTitle,
            'meta_description' => $newMetaDesc,
            'content' => $updatedContent,
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('blogs', 'excerpt')) {
            $updateData['excerpt'] = $newExcerpt;
        }

        if (Schema::hasColumn('blogs', 'meta_keywords')) {
            $updateData['meta_keywords'] = 'custom web application development, how custom web applications work, web application benefits, custom web app features';
        }

        DB::table('blogs')->where('id', $blog->id)->update($updateData);
    }

    public function down(): void
    {
        // Intentionally non-destructive: preserve informational SEO update.
    }
};
