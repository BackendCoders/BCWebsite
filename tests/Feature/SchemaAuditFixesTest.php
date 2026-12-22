<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Page;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchemaAuditFixesTest extends TestCase
{
    use RefreshDatabase;

    private function extractSchemas(string $html): array
    {
        preg_match_all('/<script[^>]*type="application\/ld\+json"[^>]*>(.*?)<\/script>/is', $html, $matches);
        $schemas = [];
        foreach ($matches[1] as $raw) {
            $decoded = json_decode(trim($raw), true);
            $this->assertIsArray($decoded, 'Invalid JSON-LD block: '.$raw);
            $schemas[] = $decoded;
        }

        return $schemas;
    }

    public function test_sitewide_logo_is_512x512_square_png_and_founding_date_is_2024_02_16(): void
    {
        $res = $this->get('/');
        $res->assertStatus(200);
        $schemas = $this->extractSchemas($res->getContent());

        $org = null;
        foreach ($schemas as $block) {
            foreach ($block['@graph'] ?? [] as $node) {
                if (($node['@id'] ?? '') === 'https://backendcodersindia.com/#organization') {
                    $org = $node;
                }
            }
        }

        $this->assertNotNull($org);
        $this->assertSame('2024-02-16', $org['foundingDate']);
        $this->assertSame('https://backendcodersindia.com/assets/images/bci-logo-512.png', $org['logo']['url']);
        $this->assertSame(512, $org['logo']['width']);
        $this->assertSame(512, $org['logo']['height']);
    }

    public function test_blog_posts_consistently_use_editorial_team_organization_author_and_team_byline(): void
    {
        $cat = Category::create(['name' => 'Tech', 'slug' => 'tech']);
        $posts = [
            Blog::firstOrCreate(
                ['slug' => 'sample-technical-post'],
                [
                    'category_id' => $cat->id,
                    'title' => 'Sample Technical Post',
                    'content' => '<h2>Overview</h2><p>Body text.</p>',
                    'is_published' => true,
                    'published_at' => now(),
                ]
            ),
            Blog::firstOrCreate(
                ['slug' => 'how-to-choose-a-website-development-company'],
                [
                    'category_id' => $cat->id,
                    'title' => 'How to Choose a Website Development Company',
                    'content' => '<h2>Checklist</h2><p>Checklist details.</p>',
                    'is_published' => true,
                    'published_at' => now(),
                ]
            ),
            Blog::firstOrCreate(
                ['slug' => 'erp-software-guide'],
                [
                    'category_id' => $cat->id,
                    'title' => 'ERP Software Guide',
                    'content' => '<h2>ERP</h2><p>ERP details.</p>',
                    'is_published' => true,
                    'published_at' => now(),
                ]
            ),
        ];

        foreach ($posts as $blog) {
            $res = $this->get('/blog/'.$blog->slug);
            $res->assertStatus(200);
            $html = $res->getContent();
            $schemas = $this->extractSchemas($html);

            $blogPosting = collect($schemas)->firstWhere('@type', 'BlogPosting');
            $this->assertNotNull($blogPosting);
            $this->assertSame('Organization', $blogPosting['author']['@type']);
            $this->assertSame('https://backendcodersindia.com/#editorial-team', $blogPosting['author']['@id']);
            $this->assertSame('Backend Coders India Editorial Team', $blogPosting['author']['name']);
            $this->assertSame('https://backendcodersindia.com/team', $blogPosting['author']['url']);
            $this->assertSame('https://backendcodersindia.com/#organization', $blogPosting['author']['parentOrganization']['@id']);
            $this->assertSame('https://backendcodersindia.com/#organization', $blogPosting['publisher']['@id']);

            $res->assertSee('class="post-byline', false);
            $res->assertSee('Backend Coders India Editorial Team', false);
            $res->assertSee('https://backendcodersindia.com/team', false);
            $res->assertSee('Written and reviewed by the Backend Coders India team in Kanpur', false);
            $res->assertSee('Meet the team', false);
            $res->assertSee('bci-logo-512.png', false);
            $res->assertDontSee('ceo.webp', false);
        }

        // /team page returns HTTP 200
        $this->get('/team')->assertStatus(200);
    }

    public function test_packages_owner_reviews_contact_service_and_project_schemas_are_valid(): void
    {
        // 1. /packages has OfferCatalog
        $packagesRes = $this->get('/packages');
        $packagesRes->assertStatus(200);
        $offerCatalog = collect($this->extractSchemas($packagesRes->getContent()))->firstWhere('@type', 'OfferCatalog');
        $this->assertNotNull($offerCatalog);
        $this->assertGreaterThanOrEqual(4, count($offerCatalog['itemListElement']));
        $this->assertSame('INR', $offerCatalog['itemListElement'][0]['priceCurrency']);

        // 2. /owner has ProfilePage wrapping #ravindra-verma
        $ownerRes = $this->get('/owner');
        $ownerRes->assertStatus(200);
        $profilePage = collect($this->extractSchemas($ownerRes->getContent()))->firstWhere('@type', 'ProfilePage');
        $this->assertNotNull($profilePage);
        $this->assertSame('https://backendcodersindia.com/owner#ravindra-verma', $profilePage['mainEntity']['@id']);

        // 3. /reviews has CollectionPage + BreadcrumbList and NO AggregateRating
        $reviewsRes = $this->get('/reviews');
        $reviewsRes->assertStatus(200);
        $reviewsSchemas = $this->extractSchemas($reviewsRes->getContent());
        $this->assertNotNull(collect($reviewsSchemas)->firstWhere('@type', 'CollectionPage'));
        $this->assertNotNull(collect($reviewsSchemas)->firstWhere('@type', 'BreadcrumbList'));
        $reviewsRes->assertDontSee('"@type": "AggregateRating"', false);

        // 4. /contact has ContactPage
        $contactRes = $this->get('/contact');
        $contactRes->assertStatus(200);
        $this->assertNotNull(collect($this->extractSchemas($contactRes->getContent()))->firstWhere('@type', 'ContactPage'));

        // 5. Digital Marketing & Software Company pages have priceCurrency INR on all Offer items
        foreach (['/digital-marketing-agency-kanpur', '/software-company-kanpur'] as $localUrl) {
            $localRes = $this->get($localUrl);
            $localRes->assertStatus(200);
            $service = collect($this->extractSchemas($localRes->getContent()))->firstWhere('@type', 'Service');
            $this->assertNotNull($service);
            foreach ($service['hasOfferCatalog']['itemListElement'] as $offer) {
                $this->assertSame('INR', $offer['priceCurrency']);
            }
        }

        // 6. Service page breadcrumb strips "| Backend Coders"
        Page::create([
            'title' => 'Website Design & Development | Backend Coders',
            'slug' => 'website-design-development',
            'meta_title' => 'Website Design & Development | Backend Coders',
            'meta_description' => 'Web design services.',
        ]);
        $svcRes = $this->get('/page/website-design-development');
        $svcRes->assertStatus(200);
        $svcBreadcrumb = collect($this->extractSchemas($svcRes->getContent()))->firstWhere('@type', 'BreadcrumbList');
        $this->assertStringNotContainsString('| Backend Coders', $svcBreadcrumb['itemListElement'][2]['name']);
        $this->assertNotEmpty($svcBreadcrumb['itemListElement'][2]['name']);

        // 7. Case study (/project/{slug}) has CreativeWork
        $project = Project::create([
            'title' => 'Custom Event Ticketing Platform',
            'category' => 'Web Application',
            'description' => 'Bespoke ticketing platform.',
            'completed_at' => '2026-06-01',
        ]);
        $projRes = $this->get('/project/'.$project->slug);
        $projRes->assertStatus(200);
        $creativeWork = collect($this->extractSchemas($projRes->getContent()))->firstWhere('@type', 'CreativeWork');
        $this->assertNotNull($creativeWork);
        $this->assertSame('Custom Event Ticketing Platform', $creativeWork['name']);
        $this->assertSame('https://backendcodersindia.com/#organization', $creativeWork['creator']['@id']);
    }
}
