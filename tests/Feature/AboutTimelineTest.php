<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutTimelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_displays_2024_establishment_timeline_without_2008_milestones(): void
    {
        $response = $this->get('/about');

        $response->assertOk()
            ->assertSee('16 February 2024 – Company Establishment')
            ->assertSee('2025 – Business Expansion')
            ->assertSee('2026 – Continued Growth')
            ->assertSee('"foundingDate": "2024-02-16"', false)
            ->assertDontSee('>2008<', false)
            ->assertDontSee('>2012<', false)
            ->assertDontSee('>2016<', false)
            ->assertDontSee('>2020<', false);
    }
}
