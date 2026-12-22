<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogRunTogetherWordsFixTest extends TestCase
{
    use RefreshDatabase;

    public function test_run_together_words_and_mobile_title_typo_are_corrected_safely(): void
    {
        $seeds = [
            'custom-software-vs-off-the-shelf-which-is-better-for-your-business' => [
                'title' => 'Custom Software vs Off-the-Shelf',
                'content' => '<p>You can managesales orbuild insimple steps, startusing andinventory theway to supportthe activitiestogether. It alsoneeds notneed a productmay anexisting productscannot bedesigned for customsoftware andworkflows, futuredevelopment, thecomplete customdevelopment, businessrequirements andyou WebApplication yourbusiness productionbatches replacesseveral datamigration.</p>',
            ],
            'mobile-app-development-cost-india' => [
                'title' => 'How Much Does Mobile App Development Costin India in 2026?',
                'meta_title' => 'How Much Does Mobile App Development Costin India in 2026? | Backend Coders India',
                'content' => '<p>For customwork you canbudget wheredevelopment andmaintenance gatewayintegration basicanalytics appwith ongoingmaintenance corefeatures apptypically productbefore thefull Thesmall reliablepost developmentusing rangedepending andMVPs sizedIndian brandedinformational notificationswith automatednotifications dataprotection sensitiveuser.</p>',
            ],
            'what-is-erp-software-and-does-your-business-need-it' => [
                'title' => 'What Is ERP Software?',
                'content' => '<p>With softwareand yourbusiness ERPsystem theorder accountingsoftware problemsregularly canbecome arerunning mayneed nothave reviewimportant thesystem managingeverything basicinventory andsupport cancost actuallyneed andconfusion oneplace anddelivers andpermissions availablequantities andmismatched illustrativeestimates sellsproducts canbe turn over spread sheets PO Ssoftware.</p>',
            ],
            'how-seo-services-in-kanpur-help-businesses-grow-online' => [
                'title' => 'How SEO Helps Kanpur Businesses Get More Enquiries',
                'content' => '<p>Businesses needto keep andconsistent orwebsite activitiesinclude onother callsto audiencecan ofpromises publishinformative.</p>',
            ],
            'how-to-choose-a-software-development-company-in-india' => [
                'title' => 'How to Choose a Software Development Company in India',
                'content' => '<p>Plan tobuild what you mayhave andprogress youprovide Nolive demos.</p>',
            ],
            'website-development-cost-india-2026' => [
                'title' => 'Website Development Cost in India (2026)',
                'content' => '<p>Theseare ranges. Costdepends on scope and should beincluded. Price ranger eflects aretypically pagemight.</p>',
            ],
            'seo-vs-google-ads-which-is-better-for-your-business-in-india' => [
                'title' => 'SEO vs Google Ads',
                'content' => '<h2>What AreGoogle Ads?</h2><h2>WhenShould You Choose Google Ads?</h2><h2>HowMuchDoSEOandGoogleAdsCostin India?</h2><p>Compare MetaAds and Google Ads.</p>',
            ],
        ];

        foreach ($seeds as $slug => $data) {
            Blog::updateOrCreate(
                ['slug' => $slug],
                array_merge($data, [
                    'is_published' => true,
                    'published_at' => now()->subDays(2),
                ])
            );
        }

        $migration = require database_path('migrations/2026_12_22_000005_fix_run_together_words_across_blogs.php');
        $migration->up();

        $rCustom = $this->get('/blog/custom-software-vs-off-the-shelf-which-is-better-for-your-business');
        $rCustom->assertOk()->assertDontSee('managesales')->assertDontSee('productionbatches')->assertSee('manage sales')->assertSee('production batches');

        $rMobile = $this->get('/blog/mobile-app-development-cost-india');
        $rMobile->assertOk()->assertDontSee('Costin')->assertDontSee('customwork')->assertDontSee('andMVPs')->assertSee('Cost in')->assertSee('custom work')->assertSee('and MVPs');

        $rErp = $this->get('/blog/what-is-erp-software-and-does-your-business-need-it');
        $rErp->assertOk()->assertDontSee('softwareand')->assertDontSee('andmismatched')->assertDontSee('PO Ssoftware')->assertSee('software and')->assertSee('and mismatched')->assertSee('POS software');

        $rSeo = $this->get('/blog/how-seo-services-in-kanpur-help-businesses-grow-online');
        $rSeo->assertOk()->assertDontSee('needto')->assertSee('need to');

        $rSoft = $this->get('/blog/how-to-choose-a-software-development-company-in-india');
        $rSoft->assertOk()->assertDontSee('Nolive')->assertSee('No live');

        $rWeb = $this->get('/blog/website-development-cost-india-2026');
        $rWeb->assertOk()->assertDontSee('Theseare')->assertSee('These are');

        $rAds = $this->get('/blog/seo-vs-google-ads-which-is-better-for-your-business-in-india');
        $rAds->assertOk()->assertDontSee('MetaAds')->assertDontSee('AreGoogle')->assertSee('Meta Ads')->assertSee('What Are Google Ads?');
    }

    public function test_blog_editor_displays_editorial_paste_guideline_and_non_blocking_check(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get(route('blogs.create'));
        $response->assertOk();
        $response->assertSee('Editorial Content-Quality Check');
        $response->assertSee('Ctrl + Shift + V');
        $response->assertSee('Check for merged words');
        $response->assertSee('7-Point Pre-Publish Checklist');
        $response->assertSee('0/7 complete');
    }
}
