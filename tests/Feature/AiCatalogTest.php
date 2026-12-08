<?php

namespace Tests\Feature;

use Tests\TestCase;

class AiCatalogTest extends TestCase
{
    public function test_ai_catalog_returns_200_valid_json(): void
    {
        $response = $this->get('/ai-catalog.json');

        $response->assertOk();
        $this->assertStringContainsString('application/json', (string) $response->headers->get('Content-Type'));

        $decoded = json_decode(file_get_contents(public_path('ai-catalog.json')), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('1.0', $decoded['specVersion']);
        $this->assertNotEmpty($decoded['entries']);
    }
}
