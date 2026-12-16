<?php

use App\Services\BlogContentFormatter;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TARGET_SLUG = 'custom-software-vs-off-the-shelf-which-is-better-for-your-business';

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

        $content = $blog->content;
        $updated = false;

        // 1. Replace the <pre class="ql-syntax">...</pre> block that holds the escaped <table> HTML
        $content = preg_replace_callback(
            '~<pre\b[^>]*class="[^"]*ql-syntax[^"]*"[^>]*>(.*?)</pre>~is',
            function (array $matches) use (&$updated): string {
                $inner = $matches[1];
                if (! str_contains($inner, '&lt;table') && ! str_contains($inner, '<table')) {
                    return $matches[0];
                }

                $decoded = html_entity_decode($inner, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                // Replace non-breaking spaces introduced by Quill inside <pre> with regular spaces
                $decoded = str_replace("\xC2\xA0", ' ', $decoded);
                $updated = true;

                return trim($decoded);
            },
            $content
        ) ?? $content;

        // 2. Remove the old 9 Important Differences comparison image reference only
        $withoutComparisonImg = preg_replace(
            '~<img\b[^>]*src="[^"]*editor_1794828603_rPR0EON4u5\.png"[^>]*>\s*~i',
            '',
            $content
        );
        if (is_string($withoutComparisonImg) && $withoutComparisonImg !== $content) {
            $content = $withoutComparisonImg;
            $updated = true;
        }

        if (! $updated) {
            return;
        }

        // Clean up any empty <p></p> left behind if the image was alone inside a <p>
        $content = preg_replace('~<p>\s*</p>~i', '', $content) ?? $content;

        $formatted = app(BlogContentFormatter::class)->format(
            $content,
            (string) ($blog->title ?? ''),
            $blog->meta_keywords ?? null
        );

        DB::table('blogs')
            ->where('id', $blog->id)
            ->update([
                'content' => $formatted['content'],
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Content remediation migration is intentionally non-destructive on rollback.
    }
};
