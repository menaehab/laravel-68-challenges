<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginatedCollectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_total_value_covers_all_pages_not_just_current_page(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Order::create([
                'reference' => sprintf('ORD-%03d', $i),
                'status' => 'paid',
                'total_amount' => 100,
            ]);
        }

        Order::create([
            'reference' => 'ORD-CANCELLED',
            'status' => 'cancelled',
            'total_amount' => 9999,
        ]);

        $response = $this->getJson('/api/orders?status=paid&per_page=5&page=1');

        $response->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.total', 15)
            ->assertJsonPath('meta.total_value', 1500);
    }

    public function test_meta_and_links_are_present(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Order::create([
                'reference' => sprintf('ORD-%03d', $i),
                'status' => 'paid',
                'total_amount' => 50,
            ]);
        }

        $response = $this->getJson('/api/orders?per_page=5&page=2');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'reference', 'status', 'total_amount'],
                ],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'last_page', 'per_page', 'total', 'total_value'],
            ])
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.total_value', 600);
    }

    public function test_page_past_the_last_has_empty_data(): void
    {
        Order::create([
            'reference' => 'ORD-001',
            'status' => 'paid',
            'total_amount' => 250,
        ]);

        $response = $this->getJson('/api/orders?per_page=5&page=10');

        $response->assertOk()
            ->assertJsonCount(0, 'data')
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('meta.total_value', 250);
    }
}
