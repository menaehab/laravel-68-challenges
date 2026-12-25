<?php

namespace Tests\Unit;

use App\Services\StockCleanupService;
use Tests\TestCase;

class TagAndStockCleanupTest extends TestCase
{
    public function test_no_duplicate_products_and_each_in_exactly_one_group(): void
    {
        $service = new StockCleanupService();

        $orders = [
            [
                'id' => 1,
                'items' => [
                    ['sku' => 'A1', 'name' => 'Alpha', 'stock' => 10, 'min_stock' => 5],
                    ['sku' => 'B1', 'name' => 'Beta', 'stock' => 2, 'min_stock' => 5],
                ],
            ],
            [
                'id' => 2,
                'items' => [
                    ['sku' => 'A1', 'name' => 'Alpha', 'stock' => 10, 'min_stock' => 5],
                    ['sku' => 'C1', 'name' => 'Gamma', 'stock' => 5, 'min_stock' => 5],
                    ['sku' => 'B1', 'name' => 'Beta', 'stock' => 2, 'min_stock' => 5],
                ],
            ],
        ];

        $result = $service->process($orders);

        $inStockSkus = collect($result['in_stock'])->pluck('sku')->all();
        $shortSkus = collect($result['short'])->pluck('sku')->all();

        $this->assertCount(2, $inStockSkus);
        $this->assertCount(1, $shortSkus);
        $this->assertEqualsCanonicalizing(['A1', 'C1'], $inStockSkus);
        $this->assertSame(['B1'], $shortSkus);
        $this->assertEmpty(array_intersect($inStockSkus, $shortSkus));
    }

    public function test_twenty_five_short_items_produce_batches_of_10_10_and_5(): void
    {
        $service = new StockCleanupService();

        $items = [];
        for ($i = 1; $i <= 25; $i++) {
            $items[] = [
                'sku' => sprintf('SHORT-%03d', $i),
                'name' => "Item {$i}",
                'stock' => 1,
                'min_stock' => 10,
            ];
        }

        $orders = [
            ['id' => 1, 'items' => array_slice($items, 0, 12)],
            ['id' => 2, 'items' => array_slice($items, 12)],
        ];

        $result = $service->process($orders);

        $this->assertCount(25, $result['short']);
        $this->assertCount(3, $result['short_batches']);
        $this->assertCount(10, $result['short_batches'][0]);
        $this->assertCount(10, $result['short_batches'][1]);
        $this->assertCount(5, $result['short_batches'][2]);
    }

    public function test_all_array_keys_are_sequential(): void
    {
        $service = new StockCleanupService();

        $orders = [
            [
                'id' => 1,
                'items' => [
                    ['sku' => 'S1', 'name' => 'Short 1', 'stock' => 0, 'min_stock' => 5],
                    ['sku' => 'I1', 'name' => 'In 1', 'stock' => 10, 'min_stock' => 5],
                    ['sku' => 'S2', 'name' => 'Short 2', 'stock' => 1, 'min_stock' => 5],
                    ['sku' => 'I2', 'name' => 'In 2', 'stock' => 8, 'min_stock' => 5],
                    ['sku' => 'S3', 'name' => 'Short 3', 'stock' => 2, 'min_stock' => 5],
                ],
            ],
        ];

        $result = $service->process($orders, 2);

        $this->assertTrue(array_is_list($result['in_stock']));
        $this->assertTrue(array_is_list($result['short']));
        $this->assertTrue(array_is_list($result['short_batches']));

        foreach ($result['short_batches'] as $batch) {
            $this->assertTrue(array_is_list($batch));
        }
    }
}
