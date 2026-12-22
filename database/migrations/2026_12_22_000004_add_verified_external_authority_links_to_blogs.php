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

        // A. Local SEO guide
        $this->updateBlogContent('what-is-local-seo-and-why-every-kanpur-business', function (string $content): string {
            if (! str_contains($content, 'support.google.com/business/answer/7091')) {
                $content = preg_replace(
                    '/\b(relevance, distance and prominence)\b/u',
                    '<a href="https://support.google.com/business/answer/7091" target="_blank" rel="noopener noreferrer">$1</a>',
                    $content,
                    1
                ) ?? $content;
            }

            if (! str_contains($content, 'support.google.com/contributionpolicy/answer/7400114')) {
                $content = preg_replace(
                    '/(Never buy fake reviews or offer rewards in exchange for positive reviews)/u',
                    '<a href="https://support.google.com/contributionpolicy/answer/7400114" target="_blank" rel="noopener noreferrer">$1</a>',
                    $content,
                    1
                ) ?? $content;
            }

            return $content;
        });

        // B. ERP guide
        $this->updateBlogContent('what-is-erp-software-and-does-your-business-need-it', function (string $content): string {
            if (! str_contains($content, 'tallysolutions.com/buy-tally')) {
                $content = preg_replace(
                    '/\b(Tally\s*Prime\'s official India pricing)\b/u',
                    '<a href="https://tallysolutions.com/buy-tally/" target="_blank" rel="noopener noreferrer">$1</a>',
                    $content,
                    1
                ) ?? $content;
            }

            if (! str_contains($content, 'einvoice.gst.gov.in')) {
                $content = preg_replace(
                    '/\b(E-invoice)\b/u',
                    '<a href="https://einvoice.gst.gov.in/" target="_blank" rel="noopener noreferrer">$1</a>',
                    $content,
                    1
                ) ?? $content;
            }

            if (! str_contains($content, 'ewaybillgst.gov.in')) {
                $content = preg_replace(
                    '/\b(e-way bill)\b/u',
                    '<a href="https://ewaybillgst.gov.in/" target="_blank" rel="noopener noreferrer">$1</a>',
                    $content,
                    1
                ) ?? $content;
            }

            return $content;
        });

        // C. SEO vs Google Ads guide
        $this->updateBlogContent('seo-vs-google-ads-which-is-better-for-your-business-in-india', function (string $content): string {
            if (! str_contains($content, 'support.google.com/google-ads/answer/142918')) {
                $content = preg_replace(
                    '/\b(ad\s*auction|adauction)\b/iu',
                    '<a href="https://support.google.com/google-ads/answer/142918" target="_blank" rel="noopener noreferrer">ad auction</a>',
                    $content,
                    1
                ) ?? $content;
            }

            return $content;
        });

        // D. How to Run Google Ads guide
        $this->updateBlogContent('how-to-run-google-ads-for-your-business-in-india-2026-guide', function (string $content): string {
            if (! str_contains($content, 'support.google.com/google-ads/answer/142918')) {
                $content = preg_replace(
                    '/\b(Google Ads runs an auction)\b/u',
                    '<a href="https://support.google.com/google-ads/answer/142918" target="_blank" rel="noopener noreferrer">$1</a>',
                    $content,
                    1
                ) ?? $content;
            }

            if (! str_contains($content, 'support.google.com/google-ads/answer/6324971')) {
                $content = preg_replace(
                    '/\b(campaign goes live)\b/u',
                    '<a href="https://support.google.com/google-ads/answer/6324971" target="_blank" rel="noopener noreferrer">$1</a>',
                    $content,
                    1
                ) ?? $content;
            }

            if (! str_contains($content, 'support.google.com/google-ads/answer/1704368')) {
                $content = preg_replace(
                    '/\b(location targeting)\b/u',
                    '<a href="https://support.google.com/google-ads/answer/1704368" target="_blank" rel="noopener noreferrer">$1</a>',
                    $content,
                    1
                ) ?? $content;
            }

            return $content;
        });
    }

    private function updateBlogContent(string $slug, callable $transformer): void
    {
        $blog = DB::table('blogs')->where('slug', $slug)->first(['id', 'content']);
        if (! $blog || ! is_string($blog->content) || $blog->content === '') {
            return;
        }

        $updatedContent = $transformer($blog->content);
        if ($updatedContent !== $blog->content) {
            $updates = [
                'content' => $updatedContent,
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
        // Editorial authority citations are forward-only.
    }
};
