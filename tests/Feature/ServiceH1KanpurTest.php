<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceH1KanpurTest extends TestCase
{
    use RefreshDatabase;

    public function test_seven_service_pages_render_intended_h1_canonical_and_single_h1(): void
    {
        $cases = [
            '/page/mobile-app-development' => [
                'h1' => 'Mobile App Development Company in Kanpur',
                'canonical' => 'https://backendcodersindia.com/page/mobile-app-development',
            ],
            '/page/erp-pos-software' => [
                'h1' => 'ERP & POS Software Company in Kanpur',
                'canonical' => 'https://backendcodersindia.com/page/erp-pos-software',
            ],
            '/page/saas-development' => [
                'h1' => 'SaaS Product Development & Engineering Services',
                'canonical' => 'https://backendcodersindia.com/page/saas-development',
            ],
            '/page/ecommerce-development' => [
                'h1' => 'Ecommerce Website Development in Kanpur',
                'canonical' => 'https://backendcodersindia.com/page/ecommerce-development',
            ],
            '/page/api-development' => [
                'h1' => 'API Development & Integration Services in Kanpur',
                'canonical' => 'https://backendcodersindia.com/page/api-development',
            ],
            '/page/startup-mvp-development' => [
                'h1' => 'MVP Development Company in Kanpur',
                'canonical' => 'https://backendcodersindia.com/page/startup-mvp-development',
            ],
            '/page/content-marketing' => [
                'h1' => 'Content Marketing Services in Kanpur',
                'canonical' => 'https://backendcodersindia.com/page/content-marketing',
            ],
        ];

        $titles = [];
        foreach ($cases as $url => $expected) {
            $response = $this->get($url);
            $response->assertOk()
                ->assertSee('<link rel="canonical" href="' . $expected['canonical'] . '">', false)
                ->assertSee('index, follow', false);

            $html = $response->getContent();
            preg_match_all('/<h1\b[^>]*>(.*?)<\/h1>/is', $html, $h1Matches);
            $this->assertCount(1, $h1Matches[0], "Expected exactly one H1 on {$url}");

            $actualH1 = html_entity_decode(trim(preg_replace('/\s+/', ' ', strip_tags($h1Matches[1][0]))), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $this->assertSame($expected['h1'], $actualH1, "Unexpected H1 on {$url}");

            preg_match('/<title>(.*?)<\/title>/is', $html, $titleMatch);
            $titles[] = trim($titleMatch[1] ?? '');
        }

        $this->assertCount(7, array_unique($titles), 'All 7 service pages must have unique titles');
    }
}
