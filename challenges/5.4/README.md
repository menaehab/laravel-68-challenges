# 5.4 Final Challenge: Farm Cooperative Dashboard

**Topic:** Module 5: Collections & Data Transformation

## Purpose
Transform raw farmer delivery records into a net-value summary after deductions, a region-by-month report, and an inventory restock plan using pure collections.

## What You'll Learn
Composing complex multi-output data pipelines purely with Laravel Collections without `for`/`foreach`/`while` loops, while safely handling empty inputs.

## Idea

Full collection pipelines without loops.

## Statement

From farmer deliveries and cooperative inventory, build a net-value summary after deductions, a region-by-month report, and a restock plan using Laravel Collections with no `for`, `foreach`, or `while` loops.

## Detailed Contract

### Service Class

- **Class:** `App\Services\CooperativeDashboardService` (`app/Services/CooperativeDashboardService.php`)
- **Method:** `public function build(array $deliveries, array $inventory, array $months): array`

### Input Shape

- `$deliveries`:
  ```php
  [
      [
          'farmer' => 'Hassan',
          'region' => 'Delta',
          'month' => '2026-01',
          'gross_value' => 1200.50,
          'deduction' => 150.25,
      ],
  ]
  ```
- `$inventory`:
  ```php
  [
      [
          'sku' => 'SEED-01',
          'name' => 'Wheat Seed',
          'stock' => 4,
          'min_stock' => 10,
      ],
  ]
  ```
- `$months`: list of month strings, e.g. `['2026-01', '2026-02', '2026-03']`.

### Output Shape

```php
[
    'summary' => [
        'gross_total' => 0.0,      // float, rounded to 2 decimals
        'deduction_total' => 0.0,  // float, rounded to 2 decimals
        'net_total' => 0.0,        // float, sum of (gross_value - deduction), rounded to 2 decimals
        'delivery_count' => 0,     // int
    ],
    'region_by_month' => [
        // sorted region => [ sorted month => float net value rounded to 2 decimals (0.0 for empty months) ]
    ],
    'restock_plan' => [
        // sequential list of items where stock < min_stock:
        // ['sku' => string, 'name' => string, 'stock' => int, 'min_stock' => int, 'deficit' => int]
    ],
]
```

### Rules

- Net value of a delivery is `gross_value - deduction`.
- `region_by_month` includes every region found in `$deliveries` (sorted ascending), and for each region includes every month from `$months` (plus any month in `$deliveries`, sorted ascending). Empty months must show `0.0`.
- `restock_plan` includes only inventory items where `stock < min_stock`, with `deficit = min_stock - stock`, as a sequential 0-indexed list.
- Empty `$deliveries`, empty `$inventory`, or empty `$months` must not throw errors.
- Do not use `for`, `foreach`, or `while` loops anywhere in `app/Services/CooperativeDashboardService.php`.

## Test Cases

- [ ] Net value matches a manual calculation
- [ ] Empty months show zero (`0.0`)
- [ ] Restock plan lists only items below minimum with accurate `deficit`
- [ ] Empty input causes no error
- [ ] No `for`, `foreach`, or `while` loops in the service code
