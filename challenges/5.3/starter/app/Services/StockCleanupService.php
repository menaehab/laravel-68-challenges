<?php

namespace App\Services;

class StockCleanupService
{
    /**
     * Extract unique products from nested orders, partition by stock level, and chunk short items.
     *
     * @param  array<int, array{id: int, items: array<int, array{sku: string, name: string, stock: int, min_stock: int}>}>  $orders
     * @return array{
     *     in_stock: array<int, array{sku: string, name: string, stock: int, min_stock: int}>,
     *     short: array<int, array{sku: string, name: string, stock: int, min_stock: int}>,
     *     short_batches: array<int, array<int, array{sku: string, name: string, stock: int, min_stock: int}>>
     * }
     */
    public function process(array $orders, int $batchSize = 10): array
    {
        // TODO: Use flatMap, unique('sku'), partition, values, and chunk.
        return [
            'in_stock' => [],
            'short' => [],
            'short_batches' => [],
        ];
    }
}
