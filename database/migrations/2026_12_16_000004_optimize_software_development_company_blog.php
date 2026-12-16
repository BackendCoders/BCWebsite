<?php

use App\Services\BlogContentFormatter;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TARGET_SLUG = 'how-to-choose-a-software-development-company-in-india';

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

        $content = ltrim($blog->content, "\xEF\xBB\xBF \t\r\n");
        $content = str_replace(["\xC2\xA0", '&nbsp;'], ' ', $content);

        // 1. Remove duplicate featured image inside the article body
        $content = preg_replace(
            '~<p\b[^>]*>\s*<img\b[^>]*src="[^"]*editor_1796115233_4rZRrCwunG\.jpg"[^>]*>\s*</p>~i',
            '',
            $content
        ) ?? $content;
        $content = preg_replace(
            '~<img\b[^>]*src="[^"]*editor_1796115233_4rZRrCwunG\.jpg"[^>]*>\s*~i',
            '',
            $content
        ) ?? $content;

        // 2. Replace 1.6 MB PNG with compressed 1200x600 JPG, explicit dimensions, and descriptive alt text
        $content = preg_replace(
            '~<img\b[^>]*src="[^"]*editor_1796112567_wt394SdVo6\.png"[^>]*>~i',
            '<img src="https://backendcodersindia.com/assets/images/fixed-price-vs-time-and-material.jpg" alt="Comparison chart of Fixed Price vs Time and Material software development models covering budget, flexibility, best use cases, scope changes, risk, and planning." width="1200" height="600" loading="lazy" decoding="async">',
            $content
        ) ?? $content;

        // 3. Fix all verified missing-space issues in article text
        $spacingFixes = [
            'tobuild' => 'to build',
            'mayhave' => 'may have',
            'aparticular' => 'a particular',
            'goodsoftware' => 'good software',
            'mayoffer' => 'may offer',
            'pointof' => 'point of',
            'andprogress' => 'and progress',
            'Howwill' => 'How will',
            'Howdoyoutest' => 'How do you test',
            'Whoownsthesource' => 'Who owns the source',
            'youprovide' => 'you provide',
            'Manybusinesses' => 'Many businesses',
            'Nolive' => 'No live',
            'Nowritten' => 'No written',
            'Noclear' => 'No clear',
            'Noexplanation' => 'No explanation',
            'notselect' => 'not select',
        ];
        $content = str_replace(array_keys($spacingFixes), array_values($spacingFixes), $content);

        // 4. Convert plain/bold section titles & broken list items into semantic H2 / H3 headings and clean lists
        $content = preg_replace(
            '~</ul>\s*<p>\s*Whether their projects are live and working\.\s*</p>~i',
            '<li>Whether their projects are live and working.</li></ul>',
            $content
        ) ?? $content;

        $content = preg_replace(
            '~<p\b[^>]*>\s*<strong>\s*2\. Make Sure They Understand Your Business\s*</strong>\s*</p>~i',
            '<h3>2. Make Sure They Understand Your Business</h3>',
            $content
        ) ?? $content;

        $content = preg_replace(
            '~<h4\b[^>]*>\s*<strong>\s*Check whether the company offers:\s*</strong>\s*</h4>~i',
            '<p><strong>Check whether the company offers:</strong></p>',
            $content
        ) ?? $content;

        $content = preg_replace(
            '~<li>\s*Also think about your future requirements\.\s*</li>\s*</ul>~i',
            '</ul><p>Also think about your future requirements.</p>',
            $content
        ) ?? $content;

        // Questions section -> H2 + ordered <ol> list
        $content = preg_replace(
            '~<p\b[^>]*>\s*Questions to Ask Before Hiring a Software Development Company\s*</p>~i',
            '<h2>Questions to Ask Before Hiring a Software Development Company</h2>',
            $content
        ) ?? $content;

        $content = preg_replace_callback(
            '~(<p\b[^>]*>\s*<strong>\s*Before making your final decision, ask these questions:\s*</strong>\s*</p>\s*)<ul>(.*?)</ul>~is',
            function (array $matches): string {
                $inner = $matches[2];
                $inner = preg_replace('~<li>\s*The answers will help you understand whether the company is suitable for your project\.\s*</li>~i', '', $inner);
                $inner = preg_replace('~<li>\s*Fixed-Price vs Time-and-Material:\s*Which Is Better\?\s*</li>~i', '', $inner);

                return $matches[1].'<ol>'.trim($inner).'</ol>'
                    .'<p>The answers will help you understand whether the company is suitable for your project.</p>'
                    .'<h2>Fixed-Price vs Time-and-Material: Which Is Better?</h2>'
                    .'<h3>Fixed-Price Development</h3>'
                    .'<p>In a fixed-price model, the project scope, deliverables, timeline, and total cost are agreed upon before development starts.</p>';
            },
            $content
        ) ?? $content;

        $content = preg_replace(
            '~<li>\s*The advantage is that you know the agreed project price in advance\.\s*</li>\s*</ul>~i',
            '</ul><p>The advantage is that you know the agreed project price in advance.</p>',
            $content
        ) ?? $content;

        $content = preg_replace(
            '~<p\b[^>]*>\s*Time-and-Material Development\s*</p>~i',
            '<h3>Time-and-Material Development</h3>',
            $content
        ) ?? $content;

        // Local vs Remote section
        $content = preg_replace(
            '~<p\b[^>]*>\s*Local Software Company vs Remote Development Company\s*</p>~i',
            '<h2>Local Software Company vs Remote Development Company</h2>',
            $content
        ) ?? $content;

        $content = preg_replace(
            '~<p\b[^>]*>\s*Local Development Company\s*</p>~i',
            '<h3>Local Development Company</h3>',
            $content
        ) ?? $content;

        $content = preg_replace(
            '~<li>\s*Remote Development Company\s+(Remote development teams[^<]+)</li>\s*</ul>~i',
            '</ul><h3>Remote Development Company</h3><p>$1</p>',
            $content
        ) ?? $content;

        $content = preg_replace(
            '~<li>\s*Location alone does not determine the quality of software development\.\s*</li>\s*</ul>~i',
            '</ul><p>Location alone does not determine the quality of software development.</p>',
            $content
        ) ?? $content;

        // Red Flags section
        $content = preg_replace(
            '~<p\b[^>]*>\s*Red Flags to Watch Before Hiring\s*</p>~i',
            '<h2>Red Flags to Watch Before Hiring</h2>',
            $content
        ) ?? $content;

        // How to Make the Right Final Decision section
        $content = preg_replace(
            '~<p\b[^>]*>\s*<strong>\s*How to Make the Right Final Decision\s*</strong>\s*</p>\s*<ul>\s*<li>\s*Before hiring, compare at least two or three development companies\.\s*</li>\s*<li>\s*Create a simple comparison based on:\s*</li>~is',
            '<h2>How to Make the Right Final Decision</h2><p>Before hiring, compare at least two or three development companies. Create a simple comparison based on:</p><ul>',
            $content
        ) ?? $content;

        // 5. Add the promised FAQ section before Final Thoughts (if not already present)
        $faqHtml = '<h2>Frequently Asked Questions</h2>'
            .'<h3>1. How do I choose the right software development company in India?</h3>'
            .'<p>Start by defining your business requirements, then shortlist companies with verifiable live projects, clear communication, transparent quotations, and post-launch support terms.</p>'
            .'<h3>2. What should I check before hiring a software development company?</h3>'
            .'<p>Review their live portfolio, relevant domain experience, technology stack, project management workflow, testing process, source-code ownership terms, and ongoing maintenance options.</p>'
            .'<h3>3. How much does custom software development cost in India?</h3>'
            .'<p>Costs depend on project scope, complexity, integrations, user roles, and ongoing support. Compare detailed scope breakdowns across quotations rather than choosing solely on the lowest initial price.</p>'
            .'<h3>4. What questions should I ask a software development company before signing a contract?</h3>'
            .'<p>Ask who will manage your project, how progress is tracked, how testing is handled before delivery, who owns the source code, how scope changes are billed, and what post-launch support is included.</p>'
            .'<h3>5. Is it better to hire a local or remote software development company?</h3>'
            .'<p>Both can work well. A local company helps if you prefer in-person meetings, while a remote team gives access to broader technical specialists—choose based on experience, communication, and delivery reliability.</p>'
            .'<h3>6. How can I evaluate a software development company\'s technical expertise?</h3>'
            .'<p>Test their live websites or applications directly, ask about the architecture and technologies chosen for similar projects, and review how they handle security, database backups, and scalability.</p>'
            .'<h3>7. What are the warning signs of an unreliable software development company?</h3>'
            .'<p>Key red flags include unrealistic delivery promises, vague scope documents, no verifiable live work, unclear source-code ownership, no testing plan, and requests for full upfront payment without milestones.</p>';

        $content = preg_replace(
            '~<h3\b[^>]*>\s*Final Thoughts\s*</h3>~i',
            (str_contains($content, 'Frequently Asked Questions') ? '' : $faqHtml).'<h2>Final Thoughts</h2>',
            $content
        ) ?? $content;

        // 6. Add verified contextual internal links (HTTP 200 canonical URLs) & fix trailing-slash / spacing on existing links
        $content = str_replace(
            'https://backendcodersindia.com/project/',
            'https://backendcodersindia.com/project',
            $content
        );
        $content = preg_replace(
            '~\s+, or learn more about our<a\b([^>]*)>\s*custom web application development services\s*</a>\.~i',
            ', or learn more about our <a$1>custom web application development services</a>.',
            $content
        ) ?? $content;

        // Add contextual links only if not already linked
        if (! str_contains($content, '/page/mobile-app-development')) {
            $content = preg_replace(
                '~Whether you want to build a website, mobile app, CRM, ERP~i',
                'Whether you want to build a website, <a href="https://backendcodersindia.com/page/mobile-app-development">mobile app</a>, CRM, <a href="https://backendcodersindia.com/page/erp-pos-software">ERP</a>',
                $content,
                1
            ) ?? $content;
        }

        if (! str_contains($content, '/service')) {
            $content = preg_replace(
                '~compare our (?:software development )?services~i',
                'explore our <a href="https://backendcodersindia.com/service">software development services</a>',
                $content,
                1
            ) ?? $content;

            if (! str_contains($content, '/service')) {
                $content = preg_replace(
                    '~If you are planning a website, business application, ERP, CRM or custom software, choose a team that focuses on quality, communication and long-term support\.~i',
                    'If you are planning a website, business application, ERP, CRM, or custom software, explore our <a href="https://backendcodersindia.com/service">software development services</a> and choose a team that focuses on quality, communication, and long-term support.',
                    $content,
                    1
                ) ?? $content;
            }
        }

        if (! str_contains($content, '/contact')) {
            $content = preg_replace(
                '~Take your time, ask the right questions, review previous projects and understand the contract before starting\.~i',
                'Take your time, ask the right questions, review previous projects, and understand the contract before starting—or <a href="https://backendcodersindia.com/contact">contact our team</a> to discuss your project scope.',
                $content,
                1
            ) ?? $content;
        }

        $formatted = app(BlogContentFormatter::class)->format(
            $content,
            (string) ($blog->title ?? ''),
            $blog->meta_keywords ?? null
        );

        DB::table('blogs')
            ->where('id', $blog->id)
            ->update([
                'content' => $formatted['content'],
                'table_of_contents' => json_encode($formatted['table_of_contents']),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Content and structure remediation migration is non-destructive on rollback.
    }
};
