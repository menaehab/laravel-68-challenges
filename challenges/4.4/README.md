# 4.4 Final Challenge: Used Car Marketplace

**Topic:** Module 4: Query Builder & Retrieval

## Purpose
Combine filtered car search, whitelisted sorting, capped pagination (`per_page <= 50`), and a single-query per-dealer sales summary report.

## What You'll Learn
Integrating conditional filtering, safe sorting, paginator query-string preservation (`withQueryString`), pagination limits, and grouped SQL reporting.

## Idea
Filtering, whitelisted sorting, capped pagination, and single-query grouped reporting together.

## Statement
Build a car search with filters, whitelisted sorting and a `per_page` cap of `50`, plus a per-dealer sales report from one grouped query.

## Detailed Contract

### Database & Models (provided in starter)
- `dealers`: `id`, `name`, `city`, `timestamps`.
- `cars`: `id`, `dealer_id` (FK -> `dealers.id`), `make`, `model`, `year` (unsignedSmallInteger), `price` (decimal 10,2), `mileage` (unsignedInteger), `sold_at` (timestamp nullable), `timestamps`.
- `App\Models\Dealer` (`cars(): HasMany`), `App\Models\Car` (`dealer(): BelongsTo`, `sold_at => 'datetime'`).

### Routes (`routes/api.php`)
| Method | URI | Controller Action |
|---|---|---|
| `GET` | `/api/cars` | `CarSearchController` (invokable) |
| `GET` | `/api/reports/dealer-sales` | `DealerSalesReportController` (invokable) |

### Behavior

#### 1. `GET /api/cars`
- Only returns **unsold** cars (`whereNull('sold_at')`).
- Optional filters applied with `when()` when filled:
  - `make`: exact match on `make`
  - `min_price`: `price >= min_price`
  - `max_price`: `price <= max_price`
  - `min_year`: `year >= min_year`
  - `dealer_id`: `dealer_id = dealer_id`
- Whitelisted sorting:
  - `sort`: `nullable|in:price,year,mileage,created_at` (default `created_at`)
  - `direction`: `nullable|in:asc,desc` (default `asc`)
  - Disallowed `sort` or `direction` returns `422`.
  - Ties ordered by `id` ascending.
- Pagination:
  - `per_page`: optional integer, default `15`, capped at maximum `50` (and minimum `1`).
  - Must preserve active query string parameters in pagination links (`->withQueryString()`).

#### 2. `GET /api/reports/dealer-sales`
- Aggregates **sold** cars (`sold_at IS NOT NULL`) per dealer in **one** grouped SQL query (joining `dealers` and `cars`).
- Optional `from` and `to` date parameters (`to` >= `from`, inclusive of full `to` day).
- Returns `200` JSON array ordered by `dealer_id` ascending:
  ```json
  [
    {
      "dealer_id": 1,
      "dealer_name": "AutoMax",
      "cars_sold": 2,
      "total_revenue": 45000.0,
      "average_price": 22500.0
    }
  ]
  ```

## Test Cases
- [ ] `per_page=500` returns only 50 cars
- [ ] Pagination links keep the active query filters
- [ ] Disallowed `sort` returns 422
- [ ] Sold cars are excluded from `GET /api/cars`
- [ ] Dealer sales report runs in one SQL query with correct figures
