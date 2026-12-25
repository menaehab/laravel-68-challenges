# 5.1 Invoice Totals

**Topic:** Module 5: Collections & Data Transformation

## Purpose
Compute the total, average, and largest paid invoice from a dataset while excluding cancelled invoices and avoiding imperative loops.

## What You'll Learn
Transforming datasets declaratively with Laravel Collection methods (`filter`, `map`, `sum`, `avg`, `max`), handling empty collections safely, and rounding decimals.

## Idea

`filter`, `map`, `sum`, `avg`, and `max` without loops.

## Statement

From a list of invoices, compute the total, average, and largest paid invoice using Laravel Collections without any `for`, `foreach`, or `while` loops.

## Detailed Contract

### Service Class

- **Class:** `App\Services\InvoiceSummaryService` (`app/Services/InvoiceSummaryService.php`)
- **Method:** `public function summarize(array $invoices): array`

### Input Shape

Each element of `$invoices` is an associative array:

```php
[
    'id' => 1,
    'amount' => 125.50,
    'status' => 'paid', // 'paid' | 'pending' | 'cancelled'
]
```

### Output Shape

Return an associative array with exact keys:

```php
[
    'total' => 0.0,   // float, sum of paid invoice amounts rounded to 2 decimal places
    'average' => 0.0, // float, average of paid invoice amounts rounded to 2 decimal places
    'largest' => 0.0, // float, largest paid invoice amount rounded to 2 decimal places
    'count' => 0,     // int, count of paid invoices
]
```

### Rules

- Only invoices with `status === 'paid'` are included (`cancelled` and `pending` invoices are excluded).
- If `$invoices` is empty or contains no paid invoices, return `0.0` for `total`, `average`, and `largest`, and `0` for `count` (never `null`).
- Round `total`, `average`, and `largest` to 2 decimal places (`round(..., 2)`).
- Do not use `for`, `foreach`, or `while` loops anywhere in `app/Services/InvoiceSummaryService.php`.

## Test Cases

- [ ] Cancelled (and non-paid) invoices are excluded
- [ ] An empty list returns zeros, not null
- [ ] Decimals are rounded to 2 places
- [ ] No `for`, `foreach`, or `while` in the service code
