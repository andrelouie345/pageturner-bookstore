<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCatalogLoadTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_endpoint_returns_expected_structure(): void
    {
        $response = $this->getJson('/api/books?per_page=100');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'isbn',
                    'title',
                    'author',
                    'price',
                    'stock_quantity',
                    'published_at',
                    'category',
                ],
            ],
            'links',
            'meta',
        ]);
    }

    public function test_load_under_concurrent_catalog_requests(): void
    {
        $responses = [];

        // This skeleton uses repeated requests to model concurrent traffic.
        // For a true concurrent benchmark, run this test against a deployed app or use a parallel HTTP client.
        for ($i = 0; $i < 50; $i++) {
            $responses[] = $this->getJson('/api/books?per_page=100');
        }

        foreach ($responses as $response) {
            $response->assertStatus(200);
            $response->assertJsonStructure(['data', 'links', 'meta']);
        }
    }
}
