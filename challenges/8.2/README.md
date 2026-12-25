# 8.2 Paginated Collection

**Topic:** Module 8: API Resources & Response Shaping

## Purpose
Return a paginated orders collection with standard `data`, `links`, and `meta` plus a `total_value` aggregate computed across the entire filtered dataset.

## What You'll Learn
Building `ResourceCollection` classes over Laravel paginators and attaching cross-page metadata using `additional()` / `with()`.

## Idea

A `ResourceCollection` over a Laravel paginator with extra aggregate metadata covering the entire filtered dataset.

## Statement

Build a paginated orders endpoint (`GET /api/orders`) that returns standard pagination `links` and `meta`, plus `meta.total_value` equal to the sum of `total_amount` across the **whole filtered set** (not just the current page).

## Detailed Contract

### Database & Model

- **Table:** `orders` (`id`, `reference`, `status`, `total_amount` unsigned integer, `timestamps`)
- **Model:** `App\Models\Order` (`app/Models/Order.php`)

### Resources

- `App\Http\Resources\OrderResource`: returns `id`, `reference`, `status`, `total_amount`.
- `App\Http\Resources\OrderCollection` (extends `Illuminate\Http\Resources\Json\ResourceCollection`): wraps paginated `OrderResource` items and exposes `meta.total_value`.

### Endpoint

- **Route:** `GET /api/orders` -> `App\Http\Controllers\OrderController@index`
- **Query Parameters:**
  - `status` (optional): filters orders by exact `status`.
  - `per_page` (optional, default `10`): number of items per page.
  - `page` (optional, default `1`): page number.
- **Response Shape:**
  ```json
  {
    "data": [
      {"id": 1, "reference": "ORD-001", "status": "paid", "total_amount": 500}
    ],
    "links": {
      "first": "...",
      "last": "...",
      "prev": null,
      "next": "..."
    },
    "meta": {
      "current_page": 1,
      "last_page": 3,
      "per_page": 10,
      "total": 25,
      "total_value": 12500
    }
  }
  ```

## Test Cases

- [ ] `meta.total_value` covers all pages of the filtered set, not just the current page
- [ ] Standard `meta` and `links` keys are present
- [ ] Requesting a page past the last returns 200 with empty `data`
