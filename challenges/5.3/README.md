# 5.3 Tag & Stock Cleanup

**Topic:** Module 5: Collections & Data Transformation

## Purpose
Flatten nested order items, deduplicate products, split in-stock items from short-stock items, and divide short items into batches of 10.

## What You'll Learn
Chaining `flatMap`, `unique`, `partition`, `pluck`, `chunk`, and `values()` to normalize nested structures and maintain sequential array keys.

## Idea

`flatMap`, `unique`, `partition`, `pluck`, and `chunk`.

## Statement

From nested orders, extract unique products, separate in-stock items from short ones, and split the short ones into batches of 10.

## Detailed Contract

### Service Class

- **Class:** `App\Services\StockCleanupService` (`app/Services/StockCleanupService.php`)
- **Method:** `public function process(array $orders, int $batchSize = 10): array`

### Input Shape

Each order contains an `items` array of products:

```php
[
    'id' => 1,
    'items' => [
        ['sku' => 'SKU-001', 'name' => 'Widget A', 'stock' => 12, 'min_stock' => 5],
        ['sku' => 'SKU-002', 'name' => 'Widget B', 'stock' => 2, 'min_stock' => 5],
    ],
]
```

### Output Shape

```php
[
    'in_stock' => [
        // sequential (0-indexed) list of unique product arrays where stock >= min_stock
    ],
    'short' => [
        // sequential (0-indexed) list of unique product arrays where stock < min_stock
    ],
    'short_batches' => [
        // sequential list of batches (each of size up to $batchSize, default 10),
        // and each batch itself is a sequential (0-indexed) array of product arrays
    ],
]
```

### Rules

- Flatten all order items across `$orders` (`flatMap`) and deduplicate by `sku` (`unique('sku')`).
- Partition unique products into `in_stock` (`stock >= min_stock`) and `short` (`stock < min_stock`).
- Every unique product must appear in exactly one of `in_stock` or `short`.
- Split `short` into chunks of `$batchSize` (default `10`).
- All returned lists (`in_stock`, `short`, `short_batches`, and every batch inside `short_batches`) must have sequential 0-based keys (`values()`).

## Test Cases

- [ ] No duplicate SKUs across orders
- [ ] Each unique product is in exactly one group (`in_stock` or `short`)
- [ ] 25 short items produce batches of 10, 10, and 5
- [ ] Array keys are sequential (`array_is_list`)
