# 14.2 Last Ticket

**Topic:** Module 14: Transactions, Locking & Concurrency

## Purpose
Prevent overselling limited event tickets under concurrent requests by holding a pessimistic row lock across the stock check and booking writes.

## What You'll Learn
Applying `lockForUpdate()` inside database transactions, preventing race conditions and negative inventory, and verifying `FOR UPDATE` locking semantics.

**Idea:** Pessimistic lock on stock.

**Statement:** Book tickets holding `lockForUpdate` across the check and the writes (MySQL or PostgreSQL).

## Detailed Contract

### Schema & Models
- `events`: `id`, `name`, `stock` (unsigned integer), `timestamps`.
- `bookings`: `id`, `event_id` (FK -> `events.id`), `user_id` (FK -> `users.id`), `quantity` (unsigned integer), `timestamps`.
- `App\Models\Event`: fillable `['name', 'stock']`, `bookings()` (`HasMany`).
- `App\Models\Booking`: fillable `['event_id', 'user_id', 'quantity']`, `event()` (`BelongsTo`), `user()` (`BelongsTo`).

### Endpoint
- `POST /api/events/{event}/bookings` (`App\Http\Controllers\BookingController@store`)
- Request JSON:
  ```json
  {
    "user_id": 1,
    "quantity": 1
  }
  ```
- Validation:
  - `user_id`: required, integer, exists in `users,id`.
  - `quantity`: optional integer `>= 1` (defaults to `1`).
- Transaction & Locking rules:
  - Wrap the stock check, stock decrement, and booking insert inside `DB::transaction()`.
  - Lock the event row using `Event::whereKey($eventId)->lockForUpdate()->firstOrFail()`.
  - If `$event->stock < $quantity`, return `409 Conflict` with no booking created and no stock change.
  - Otherwise decrement `$event->stock` by `$quantity`, save, create `Booking`, and return `201 Created`:
    ```json
    {
      "booking": {
        "id": 1,
        "event_id": 1,
        "user_id": 1,
        "quantity": 1
      },
      "remaining_stock": 4
    }
    ```

## Test Cases
- [ ] 20 requests for 5 tickets give exactly 5 successes
- [ ] Stock never goes negative
- [ ] The query contains `for update`
- [ ] A failure creates no booking
