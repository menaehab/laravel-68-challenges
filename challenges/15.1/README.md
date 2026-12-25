# 15.1 Order State Machine

**Topic:** Module 15: Advanced Eloquent & Domain Modelling

## Purpose
Model order lifecycle states (`draft`, `paid`, `shipped`, `cancelled`) with an explicit transition map, business guards, history logging, and blocked direct status writes.

## What You'll Learn
Implementing domain state machines with PHP Enums, enforcing transition guards (e.g. cannot pay an empty order), recording audit history, and protecting invariants on models.

**Idea:** Allowed transitions with history.

**Statement:** States `draft`, `paid`, `shipped` and `cancelled` with a transition map and guards.

## Detailed Contract

### Schema, Enum & Models
- Enum: `App\Enums\OrderStatus` (`string`-backed):
  - `Draft = 'draft'`
  - `Paid = 'paid'`
  - `Shipped = 'shipped'`
  - `Cancelled = 'cancelled'`
- Exception: `App\Exceptions\InvalidOrderTransitionException` (extends `\DomainException`).
- Tables:
  - `orders`: `id`, `user_id` (FK -> `users.id`), `status` (string, default `'draft'`), `timestamps`.
  - `order_items`: `id`, `order_id` (FK -> `orders.id`), `sku`, `quantity` (unsigned int), `unit_price` (unsigned int), `timestamps`.
  - `order_status_histories`: `id`, `order_id` (FK -> `orders.id`), `from_status`, `to_status`, `user_id` (nullable FK -> `users.id`), `reason` (nullable string), `timestamps`.
- Models: `App\Models\Order`, `App\Models\OrderItem`, `App\Models\OrderStatusHistory`.

### State Machine Rules
- Allowed transitions:
  - `draft` -> `paid`, `cancelled`
  - `paid` -> `shipped`, `cancelled`
  - `shipped` -> *(none)*
  - `cancelled` -> *(none)*
- Method on `Order`:
  `public function transitionTo(OrderStatus|string $target, ?User $actor = null, ?string $reason = null): self`
  - Validates the transition against the transition map; throws `InvalidOrderTransitionException` if disallowed.
  - Guard: transitioning to `paid` requires at least one `OrderItem` (`$this->items()->exists()`); otherwise throws `InvalidOrderTransitionException`.
  - Updates `status` and creates an `OrderStatusHistory` record (`from_status`, `to_status`, `user_id`, `reason`).
- Direct status writes (e.g. `$order->update(['status' => 'paid'])` or `$order->status = 'shipped'; $order->save();`) outside `transitionTo()` MUST be rejected by throwing `InvalidOrderTransitionException`.

## Test Cases
- [ ] An allowed transition succeeds and records history
- [ ] A forbidden one throws
- [ ] A guard blocks `paid` without items
- [ ] Direct status writes are rejected
