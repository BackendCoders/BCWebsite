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

        // 1. ERP Guide: promote main sections to <h2> and sub-points to <h3>, remove duplicate title heading
        $this->transformBlog('what-is-erp-software-and-does-your-business-need-it', function (string $content): string {
            $content = preg_replace(
                '/<h4[^>]*>\s*(?:<strong>)?\s*What Is ERP Software and Does Your Business Need It\?\s*(?:<\/strong>)?\s*<\/h4>/iu',
                '',
                $content,
                1
            ) ?? $content;

            $h2Titles = [
                'What Is ERP Software\?',
                'How Does ERP Software Work\?',
                '7 Signs Your Business Is Ready for ERP Software',
                'Tally vs Cloud ERP vs Custom ERP(?:: Which Should You Choose\?)?',
                'ERP Software Cost in India',
                '(?:Real Business )?Example: A Textile (?:Company|Business) in Kanpur',
                'ERP Software and GST Compliance(?: in India)?',
                'How to Choose the Right ERP Software(?: for Your Business)?',
                'Final Thoughts',
            ];

            foreach ($h2Titles as $pattern) {
                $content = preg_replace(
                    '/<(?:h4|p)[^>]*>\s*(?:<strong>)?\s*(' . $pattern . ')\s*(?:<\/strong>)?\s*<\/(?:h4|p)>/iu',
                    '<h2>$1</h2>',
                    $content
                ) ?? $content;
            }

            // Sub-points -> <h3>
            $content = preg_replace(
                '/<h4[^>]*>\s*(?:<strong>)?\s*(7\. You Want Better Control Over Your Business)\s*(?:<\/strong>)?\s*<\/h4>/iu',
                '<h3>$1</h3>',
                $content
            ) ?? $content;

            for ($i = 1; $i <= 6; $i++) {
                $content = preg_replace(
                    '/<p[^>]*>\s*(?:<strong>)?\s*(' . $i . '\.\s+[^<]{6,90}?)\s*(?:<\/strong>)?\s*<\/p>/iu',
                    '<h3>$1</h3>',
                    $content,
                    1
                ) ?? $content;
            }

            foreach (['Tally or [Aa]ccounting [Ss]oftware', 'Cloud ERP', 'Custom ERP'] as $sub) {
                $content = preg_replace(
                    '/<(?:h4|p)[^>]*>\s*(?:<strong>)?\s*(' . $sub . ')\s*(?:<\/strong>)?\s*<\/(?:h4|p)>/iu',
                    '<h3>$1</h3>',
                    $content
                ) ?? $content;
            }

            return $content;
        });

        // 2. SEO vs Google Ads: remove duplicate title <h3>, promote main sections to <h2> and sub-points to <h3>
        $this->transformBlog('seo-vs-google-ads-which-is-better-for-your-business-in-india', function (string $content): string {
            $content = preg_replace(
                '/<h3[^>]*>\s*(?:<strong>)?\s*SEO vs Google Ads: Which Is Better for Your Business in India\?\s*(?:<\/strong>)?\s*<\/h3>/iu',
                '',
                $content,
                1
            ) ?? $content;

            foreach ([
                'What Is SEO\?',
                'What Are Google Ads\?',
                'When Should You Choose Google Ads\?',
                'How Much Do SEO and Google Ads Cost in India\?',
                'Here is a simple three-stage plan\.',
                'How to Decide: 3 Simple Questions',
            ] as $h2) {
                $content = preg_replace(
                    '/<(?:h3|h4|p)[^>]*>\s*(?:<strong>)?\s*(' . $h2 . ')\s*(?:<\/strong>)?\s*<\/(?:h3|h4|p)>/iu',
                    '<h2>$1</h2>',
                    $content
                ) ?? $content;
            }

            foreach ([
                'Google Ads can help businesses:',
                'What about SEO costs\?',
                'Stage 1: Start with Google Ads',
                'Stage 2: Build Your SEO Foundation',
                'Stage 3:[^<]{3,80}',
            ] as $h3) {
                $content = preg_replace(
                    '/<h4[^>]*>\s*(?:<strong>)?\s*(' . $h3 . ')\s*(?:<\/strong>)?\s*<\/h4>/iu',
                    '<h3>$1</h3>',
                    $content
                ) ?? $content;
            }

            return $content;
        });

        // 3. Website Development Cost Guide: promote plain/bold section titles to <h2>
        $this->transformBlog('website-development-cost-india-2026', function (string $content): string {
            foreach ([
                'What Factors Affect Website Development Cost in India\?',
                'What Backend Coders India Charges for Website Development',
            ] as $h2) {
                $content = preg_replace(
                    '/<p[^>]*>\s*(?:<strong>)?\s*(' . $h2 . ')\s*(?:<\/strong>)?\s*<\/p>/iu',
                    '<h2>$1</h2>',
                    $content
                ) ?? $content;
            }

            return $content;
        });

        // 4. Custom vs Off-the-Shelf: promote <h4> main sections to <h2> and sub-points to <h3>
        $this->transformBlog('custom-software-vs-off-the-shelf-which-is-better-for-your-business', function (string $content): string {
            $content = preg_replace(
                '/<h4[^>]*>\s*(?:<strong>)?\s*(What Is Custom Software Development\?|Custom Software vs Off-the-Shelf: 9 Important Differences)\s*(?:<\/strong>)?\s*<\/h4>/iu',
                '<h2>$1</h2>',
                $content
            ) ?? $content;

            $content = preg_replace(
                '/<h4[^>]*>\s*(?:<strong>)?\s*(Benefits of custom software:)\s*(?:<\/strong>)?\s*<\/h4>/iu',
                '<h3>$1</h3>',
                $content
            ) ?? $content;

            return $content;
        });
    }

    private function transformBlog(string $slug, callable $transformer): void
    {
        $blog = DB::table('blogs')->where('slug', $slug)->first(['id', 'content']);
        if (! $blog || ! is_string($blog->content) || $blog->content === '') {
            return;
        }

        $updated = $transformer($blog->content);
        if ($updated !== $blog->content) {
            $updates = [
                'content' => $updated,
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
        // Heading normalization is forward-only.
    }
};
