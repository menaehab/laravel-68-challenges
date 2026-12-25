# 8.4 Final Challenge: Wholesale Supplier

**Topic:** Module 8: API Resources & Response Shaping

## Purpose
Expose wholesale products and orders with role-conditional `margin` fields, `whenLoaded` customer nesting, zero lazy loading, and the shared error envelope.

## What You'll Learn
Using conditional resource attributes (`when`, `whenLoaded`), preventing N+1 queries with eager loading and `Model::preventLazyLoading()`, and unifying API response contracts.

## Idea

Conditional API resources (`when`, `whenLoaded`), N+1 prevention with zero lazy loading, and a shared JSON error envelope.

## Statement

Expose wholesale products and orders endpoints where `margin` is visible to `staff` users only (never to `customer` users), `customer` details on orders are included only when eager-loaded (`whenLoaded`), no lazy loading occurs, and all API errors use the shared `{error: {code, message, details}}` envelope.

## Detailed Contract

### Database & Models

- **`users`**: adds `role` string column (default `'customer'`; values: `'customer'` or `'staff'`).
- **`customers`** (`App\Models\Customer`): `id`, `name`, `email`, `timestamps`.
- **`wholesale_products`** (`App\Models\WholesaleProduct`): `id`, `sku`, `name`, `price` (unsignedInteger), `cost` (unsignedInteger), `timestamps`.
- **`wholesale_orders`** (`App\Models\WholesaleOrder`): `id`, `customer_id` (FK -> `customers.id`), `product_id` (FK -> `wholesale_products.id`), `quantity` (unsignedInteger), `timestamps`.

### API Resources

1. **`App\Http\Resources\CustomerResource`**:
   - Returns `id`, `name`, `email`.
2. **`App\Http\Resources\WholesaleProductResource`**:
   - Always returns: `id`, `sku`, `name`, `price`.
   - Conditionally includes `'margin' => $this->when($request->user()?->role === 'staff', fn () => $this->price - $this->cost)`.
   - Never exposes `cost` or `margin` to non-staff users.
3. **`App\Http\Resources\WholesaleOrderResource`**:
   - Always returns: `id`, `quantity`, `'product' => new WholesaleProductResource($this->whenLoaded('product'))`.
   - Conditionally includes `'customer' => new CustomerResource($this->whenLoaded('customer'))`.

### Endpoints (all under `auth:sanctum`)

- `GET /api/wholesale/products` -> `WholesaleProductController@index`
- `GET /api/wholesale/orders` -> `WholesaleOrderController@index`
  - Always eager-loads `product`.
  - Eager-loads `customer` ONLY when `?include=customer` is present in the query string.
  - Must execute a constant number of SQL queries whether there is 1 order or 30 orders (no N+1, no lazy loading).
- `GET /api/wholesale/orders/{wholesaleOrder}` -> `WholesaleOrderController@show`
  - Eager-loads `product` (and `customer` when `?include=customer`).

### Shared Error Envelope (`bootstrap/app.php`)

All API errors (`401`, `403`, `404`, `422`, `500`) return:

```json
{
  "error": {
    "code": "NOT_FOUND",
    "message": "Resource not found.",
    "details": null
  }
}
```

## Test Cases

- [ ] A `customer` user never sees `margin` on products or order products
- [ ] A `staff` user sees `margin` (`price - cost`)
- [ ] `customer` is omitted from order JSON unless `?include=customer` is passed (`whenLoaded`)
- [ ] Query count is identical for 1 order vs 30 orders
- [ ] No lazy loading occurs (`Model::preventLazyLoading(true)`)
- [ ] Shared error envelope is returned for `401` and `404`
