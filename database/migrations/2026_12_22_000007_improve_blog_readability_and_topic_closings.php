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

        // 1. Website Development Cost Guide
        $this->updateArticle('website-development-cost-india-2026', function (string $content): string {
            $content = str_replace(
                [
                    'utilise',
                    'facilitate',
                    'up time',
                    'The wide price range reflects the difference between a template-based WordPress site (lower end) and a fully custom designed WordPress build with page builder layouts, custom post types, and advanced functionality (upper end).',
                ],
                [
                    'use',
                    'help',
                    'uptime',
                    'A template-based WordPress site sits at the lower end of this range. A custom-designed WordPress build with page builder layouts, custom post types, and advanced features sits at the upper end.',
                ],
                $content
            );

            if (! str_contains($content, 'Plan Your Website Budget with Confidence')) {
                $closing = <<<'HTML'
<h2>Plan Your Website Budget with Confidence</h2>
<ul>
    <li>Website costs depend on the type and scope of the project.</li>
    <li>Design, features, integrations, and ongoing support affect the total cost.</li>
    <li>Choosing the right package depends on your business's actual requirements.</li>
</ul>
<p><a href="https://backendcodersindia.com/packages">See our website packages from ₹7,999 →</a></p>
HTML;
                $content .= $closing;
            }

            return $content;
        });

        // 2. ERP Guide
        $this->updateArticle('what-is-erp-software-and-does-your-business-need-it', function (string $content): string {
            $content = str_replace(['utilise', 'facilitate'], ['use', 'help'], $content);

            if (! str_contains($content, 'Choose the Right ERP and POS Solution for Your Business')) {
                $closing = <<<'HTML'
<h2>Choose the Right ERP and POS Solution for Your Business</h2>
<ul>
    <li>ERP connects important business operations across sales, inventory, purchasing, and accounts.</li>
    <li>The right system depends on your business size, processes, and reporting needs.</li>
    <li>Implementation, training, support, and integration should be factored into your plan.</li>
</ul>
<p><a href="https://backendcodersindia.com/page/erp-pos-software">Talk to us about ERP and POS software for your Kanpur business →</a></p>
HTML;

                if (preg_match('/<(?:h[2-4]|p)[^>]*>\s*(?:<strong>)?\s*Final Thoughts\b.*$/isu', $content)) {
                    $content = preg_replace(
                        '/<(?:h[2-4]|p)[^>]*>\s*(?:<strong>)?\s*Final Thoughts\b.*$/isu',
                        $closing,
                        $content,
                        1
                    ) ?? ($content . $closing);
                } else {
                    $content .= $closing;
                }
            }

            return $content;
        });

        // 3. SEO vs Google Ads Guide
        $this->updateArticle('seo-vs-google-ads-which-is-better-for-your-business-in-india', function (string $content): string {
            $content = str_replace(['utilise', 'facilitate'], ['use', 'help'], $content);

            if (! str_contains($content, 'Choose the Right Mix of SEO and Google Ads')) {
                $closing = <<<'HTML'
<h2>Choose the Right Mix of SEO and Google Ads</h2>
<ul>
    <li>SEO can support long-term organic visibility and steady search discovery.</li>
    <li>Google Ads can help businesses reach people actively searching for relevant services right away.</li>
    <li>The right mix depends on your budget, competition, goals, and time frame.</li>
</ul>
<p><a href="https://backendcodersindia.com/seo">Get a free SEO audit →</a> &nbsp;|&nbsp; <a href="https://backendcodersindia.com/page/ppc-ads-google-ads">Plan a Google Ads campaign →</a></p>
HTML;

                if (preg_match('/<(?:h[2-4]|p)[^>]*>\s*(?:<strong>)?\s*(?:Final Thoughts|Looking to improve your website rankings)\b.*$/isu', $content)) {
                    $content = preg_replace(
                        '/<(?:h[2-4]|p)[^>]*>\s*(?:<strong>)?\s*(?:Final Thoughts|Looking to improve your website rankings)\b.*$/isu',
                        $closing,
                        $content,
                        1
                    ) ?? ($content . $closing);
                } else {
                    $content .= $closing;
                }
            }

            return $content;
        });

        // 4. Local SEO Guide
        $this->updateArticle('what-is-local-seo-and-why-every-kanpur-business', function (string $content): string {
            $content = str_replace(['utilise', 'facilitate'], ['use', 'help'], $content);

            if (! str_contains($content, 'Help Local Customers Find Your Business')) {
                $closing = <<<'HTML'
<h2>Help Local Customers Find Your Business</h2>
<ul>
    <li>Accurate business information helps customers find and contact your business quickly.</li>
    <li>Reviews, relevance, distance, and prominence influence local search visibility.</li>
    <li>Consistent local details and useful website content support ongoing local marketing.</li>
</ul>
<p><a href="https://backendcodersindia.com/page/local-seo">Explore local SEO services in Kanpur →</a></p>
HTML;

                if (preg_match('/<(?:h[2-4]|p)[^>]*>\s*(?:<strong>)?\s*(?:Final Thoughts|If you want to improve your local search presence)\b.*$/isu', $content)) {
                    $content = preg_replace(
                        '/<(?:h[2-4]|p)[^>]*>\s*(?:<strong>)?\s*(?:Final Thoughts|If you want to improve your local search presence)\b.*$/isu',
                        $closing,
                        $content,
                        1
                    ) ?? ($content . $closing);
                } else {
                    $content .= $closing;
                }
            }

            return $content;
        });

        // 5. Custom vs Off-the-Shelf Software Guide
        $this->updateArticle('custom-software-vs-off-the-shelf-which-is-better-for-your-business', function (string $content): string {
            $content = str_replace(['utilise', 'facilitate', 'thinkabout'], ['use', 'help', 'think about'], $content);

            if (! str_contains($content, 'Choose Software That Fits Your Business Operations')) {
                $closing = <<<'HTML'
<h2>Choose Software That Fits Your Business Operations</h2>
<ul>
    <li>Off-the-shelf software can suit businesses with standard, ready-to-use requirements.</li>
    <li>Custom software may be useful when workflows or integrations need greater flexibility.</li>
    <li>The decision should weigh upfront and long-term cost, maintenance, scalability, and operational needs.</li>
</ul>
<p><a href="https://backendcodersindia.com/page/custom-web-applications">Discuss a custom web application →</a></p>
HTML;

                if (preg_match('/<(?:h[2-4]|p)[^>]*>\s*(?:<strong>)?\s*(?:Final Thoughts|Before making a decision, compare the full five-year cost)\b.*$/isu', $content)) {
                    $content = preg_replace(
                        '/<(?:h[2-4]|p)[^>]*>\s*(?:<strong>)?\s*(?:Final Thoughts|Before making a decision, compare the full five-year cost)\b.*$/isu',
                        $closing,
                        $content,
                        1
                    ) ?? ($content . $closing);
                } else {
                    $content .= $closing;
                }
            }

            return $content;
        });

        // 6. Mobile App Development Cost Guide
        $this->updateArticle('mobile-app-development-cost-india', function (string $content): string {
            $content = str_replace(
                ['utilise', 'facilitate', 'to₹30,00,000', 'andstreaming', 'nota'],
                ['use', 'help', 'to ₹30,00,000', 'and streaming', 'not a'],
                $content
            );

            if (! str_contains($content, 'Plan Your Mobile App Development Budget')) {
                $closing = <<<'HTML'
<h2>Plan Your Mobile App Development Budget</h2>
<ul>
    <li>App costs depend on features, platforms, integrations, and overall complexity.</li>
    <li>Maintenance, hosting, and ongoing improvements should be part of your budget.</li>
    <li>A clear feature scope helps businesses estimate development costs accurately.</li>
</ul>
<p><a href="https://backendcodersindia.com/packages">See our app packages from ₹19,999 →</a></p>
HTML;
                $content .= $closing;
            }

            return $content;
        });

        // 7. How to Run Google Ads Guide
        $this->updateArticle('how-to-run-google-ads-for-your-business-in-india-2026-guide', function (string $content): string {
            $content = str_replace(['utilise', 'facilitate'], ['use', 'help'], $content);

            if (! str_contains($content, 'Run Google Ads Campaigns with a Clear Plan')) {
                $closing = <<<'HTML'
<h2>Run Google Ads Campaigns with a Clear Plan</h2>
<ul>
    <li>Define campaign goals and conversion tracking before creating ads.</li>
    <li>Choose relevant keywords, focused location targeting, and dedicated landing pages.</li>
    <li>Monitor campaign performance regularly and follow Google's advertising policies.</li>
</ul>
<p><a href="https://backendcodersindia.com/page/ppc-ads-google-ads">Get help with Google Ads in Kanpur →</a></p>
HTML;
                $content .= $closing;
            }

            return $content;
        });
    }

    private function updateArticle(string $slug, callable $transformer): void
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
        // Editorial readability and closing updates are forward-only.
    }
};
