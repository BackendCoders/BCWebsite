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

        $articleFixes = [
            // A. Custom vs Off-the-Shelf (23 distinct known + 3 additional = 26)
            'custom-software-vs-off-the-shelf-which-is-better-for-your-business' => [
                'managesales' => 'manage sales',
                'orbuild' => 'or build',
                'insimple' => 'in simple',
                'startusing' => 'start using',
                'andinventory' => 'and inventory',
                'theway' => 'the way',
                'supportthe' => 'support the',
                'activitiestogether' => 'activities together',
                'alsoneeds' => 'also needs',
                'notneed' => 'not need',
                'productmay' => 'product may',
                'anexisting' => 'an existing',
                'productscannot' => 'products cannot',
                'bedesigned' => 'be designed',
                'customsoftware' => 'custom software',
                'andworkflows' => 'and workflows',
                'futuredevelopment' => 'future development',
                'thecomplete' => 'the complete',
                'customdevelopment' => 'custom development',
                'businessrequirements' => 'business requirements',
                'andyou' => 'and you',
                'WebApplication' => 'Web Application',
                'yourbusiness' => 'your business',
                'productionbatches' => 'production batches',
                'replacesseveral' => 'replaces several',
                'datamigration' => 'data migration',
            ],

            // B. Mobile App Development Cost (16 known + 7 additional)
            'mobile-app-development-cost-india' => [
                'customwork' => 'custom work',
                'canbudget' => 'can budget',
                'wheredevelopment' => 'where development',
                'andmaintenance' => 'and maintenance',
                'gatewayintegration' => 'gateway integration',
                'basicanalytics' => 'basic analytics',
                'appwith' => 'app with',
                'ongoingmaintenance' => 'ongoing maintenance',
                'corefeatures' => 'core features',
                'apptypically' => 'app typically',
                'productbefore' => 'product before',
                'thefull' => 'the full',
                'Thesmall' => 'The small',
                'reliablepost' => 'reliable post',
                'developmentusing' => 'development using',
                'rangedepending' => 'range depending',
                'andMVPs' => 'and MVPs',
                'sizedIndian' => 'sized Indian',
                'brandedinformational' => 'branded informational',
                'notificationswith' => 'notifications with',
                'automatednotifications' => 'automated notifications',
                'dataprotection' => 'data protection',
                'sensitiveuser' => 'sensitive user',
            ],

            // C. ERP Guide (17 known + 12 additional)
            'what-is-erp-software-and-does-your-business-need-it' => [
                'softwareand' => 'software and',
                'yourbusiness' => 'your business',
                'ERPsystem' => 'ERP system',
                'theorder' => 'the order',
                'accountingsoftware' => 'accounting software',
                'problemsregularly' => 'problems regularly',
                'canbecome' => 'can become',
                'arerunning' => 'are running',
                'mayneed' => 'may need',
                'nothave' => 'not have',
                'reviewimportant' => 'review important',
                'thesystem' => 'the system',
                'managingeverything' => 'managing everything',
                'basicinventory' => 'basic inventory',
                'andsupport' => 'and support',
                'cancost' => 'can cost',
                'actuallyneed' => 'actually need',
                'andconfusion' => 'and confusion',
                'oneplace' => 'one place',
                'anddelivers' => 'and delivers',
                'andpermissions' => 'and permissions',
                'availablequantities' => 'available quantities',
                'andmismatched' => 'and mismatched',
                'illustrativeestimates' => 'illustrative estimates',
                'sellsproducts' => 'sells products',
                'canbe' => 'can be',
                'turn over' => 'turnover',
                'spread sheets' => 'spreadsheets',
                'PO Ssoftware' => 'POS software',
            ],

            // D. SEO Services in Kanpur (7 known + 2 additional)
            'how-seo-services-in-kanpur-help-businesses-grow-online' => [
                'needto' => 'need to',
                'andconsistent' => 'and consistent',
                'orwebsite' => 'or website',
                'activitiesinclude' => 'activities include',
                'onother' => 'on other',
                'callsto' => 'calls to',
                'audiencecan' => 'audience can',
                'ofpromises' => 'of promises',
                'publishinformative' => 'publish informative',
            ],

            // E. Software Company Guide (5 known)
            'how-to-choose-a-software-development-company-in-india' => [
                'tobuild' => 'to build',
                'mayhave' => 'may have',
                'andprogress' => 'and progress',
                'youprovide' => 'you provide',
                'Nolive' => 'No live',
            ],

            // F. Website Development Cost Guide (3 known + 3 additional)
            'website-development-cost-india-2026' => [
                'Theseare' => 'These are',
                'Costdepends' => 'Cost depends',
                'beincluded' => 'be included',
                'ranger eflects' => 'range reflects',
                'aretypically' => 'are typically',
                'pagemight' => 'page might',
            ],

            // G. SEO vs Google Ads (known merged term + heading typos if present)
            'seo-vs-google-ads-which-is-better-for-your-business-in-india' => [
                'MetaAds' => 'Meta Ads',
                'AreGoogle' => 'Are Google',
                'WhenShould' => 'When Should',
                'HowMuchDoSEOandGoogleAdsCostin' => 'How Much Do SEO and Google Ads Cost in',
            ],
        ];

        foreach ($articleFixes as $slug => $map) {
            $blog = DB::table('blogs')
                ->where('slug', $slug)
                ->first(['id', 'title', 'meta_title', 'content']);

            if (! $blog) {
                continue;
            }

            $updates = [];

            if (is_string($blog->content) && $blog->content !== '') {
                $newContent = $this->replaceOutsideHtmlAttributes($blog->content, $map);
                if ($newContent !== $blog->content) {
                    $updates['content'] = $newContent;
                }
            }

            if ($slug === 'mobile-app-development-cost-india') {
                if (is_string($blog->title) && str_contains($blog->title, 'Costin')) {
                    $updates['title'] = str_replace('Costin', 'Cost in', $blog->title);
                }
                if (is_string($blog->meta_title) && str_contains($blog->meta_title, 'Costin')) {
                    $updates['meta_title'] = str_replace('Costin', 'Cost in', $blog->meta_title);
                }
            }

            if ($updates !== []) {
                $updates['updated_at'] = now();
                if (Schema::hasColumn('blogs', 'content_updated_at')) {
                    $updates['content_updated_at'] = now();
                }
                DB::table('blogs')->where('id', $blog->id)->update($updates);
            }
        }
    }

    /**
     * Replace whole-word matches only inside HTML text nodes, never inside tags/URLs/attributes.
     */
    private function replaceOutsideHtmlAttributes(string $html, array $map): string
    {
        $parts = preg_split('/(<[^>]+>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts)) {
            return $html;
        }

        foreach ($parts as $index => $part) {
            if ($part === '' || str_starts_with($part, '<')) {
                continue;
            }

            foreach ($map as $wrong => $right) {
                $parts[$index] = preg_replace(
                    '/\b' . preg_quote($wrong, '/') . '\b/u',
                    $right,
                    $parts[$index]
                ) ?? $parts[$index];
            }
        }

        return implode('', $parts);
    }

    public function down(): void
    {
        // Spacing corrections are forward-only.
    }
};
