# 4.3 Sales Aggregation

**Topic:** Module 4: Query Builder & Retrieval

## Purpose
Generate a per-branch sales report (count, total, average, and largest sale) for a requested date range in a single SQL query.

## What You'll Learn
Writing SQL aggregate queries (`COUNT`, `SUM`, `AVG`, `MAX`) with `GROUP BY`, handling inclusive end-of-day date ranges, and validating date boundaries.

## Idea
SQL `COUNT`, `SUM`, `AVG` and `MAX` grouped in a single query.

## Statement
`GET /api/reports/sales?from=&to=` returns `count`, `total`, `average` and `largest` sale per branch.

## Detailed Contract

### Database & Model (provided in starter)
- Table `sales`: `id`, `branch` (string), `amount` (decimal 10,2), `sold_at` (timestamp), `timestamps`.
- Model `App\Models\Sale` with `$fillable = ['branch', 'amount', 'sold_at']` and `sold_at` cast to `datetime`.

### Route (`routes/api.php`)
| Method | URI | Controller Action |
|---|---|---|
| `GET` | `/api/reports/sales` | `SalesReportController` (invokable) |

### Validation & Behavior
- `from`: `required|date`
- `to`: `required|date|after_or_equal:from`
- If `from` is after `to` (or missing/invalid), return `422 Unprocessable Entity`.
- The date range must include the **entire** `to` day (from `Carbon::parse($from)->startOfDay()` to `Carbon::parse($to)->endOfDay()`).
- Must execute in **one** SQL query using `GROUP BY branch`, ordered by `branch` ascending.
- Returns `200 OK` with a JSON array of objects (or `[]` if no sales match):
  ```json
  [
    {
      "branch": "North",
      "count": 3,
      "total": 450.0,
      "average": 150.0,
      "largest": 250.0
    }
  ]
  ```

## Test Cases
- [ ] Figures (`count`, `total`, `average`, `largest`) match known data
- [ ] The end date (`to`) includes its whole day (e.g. `23:59:59`)
- [ ] `from` after `to` returns 422
- [ ] A period without data returns 200 with an empty list
- [ ] Executes in exactly one SQL query
