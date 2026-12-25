# 12.2 Domain Event Listeners

**Topic:** Module 12: Queues, Jobs & Events

## Purpose
Dispatch an `OrderPlaced` domain event handled by both a synchronous stock-decrement listener and a queued confirmation-email listener via automatic event discovery.

## What You'll Learn
Decoupling side effects with Laravel Events and Listeners, combining sync and `ShouldQueue` listeners, and relying on Laravel event auto-discovery.

## Idea

An event with a synchronous and a queued listener.

## Statement

`OrderPlaced` updates stock immediately and sends an email through the queue, using event discovery.

## Detailed Contract

### Schema & Models

- `products` table: `id`, `name` (string), `stock` (unsignedInteger), `timestamps`.
- `orders` table: `id`, `product_id` (foreign key to `products.id`), `quantity` (unsignedInteger), `customer_email` (string), `timestamps`.
- `App\Models\Product` and `App\Models\Order` (`order->product()`).

### Event & Listeners (Event Discovery — NO manual `Event::listen`)

- `App\Events\OrderPlaced`: carries `public readonly Order $order`.
- `App\Listeners\DecrementProductStock` (**synchronous** — does NOT implement `ShouldQueue`):
  - `handle(OrderPlaced $event): void`: decrements the product's `stock` by `$event->order->quantity`.
- `App\Listeners\SendOrderConfirmationEmail` (**queued** — implements `Illuminate\Contracts\Queue\ShouldQueue`):
  - `handle(OrderPlaced $event): void`: sends `App\Mail\OrderConfirmationMail` to `$event->order->customer_email`.
- Both listeners must be auto-discovered by Laravel's event discovery (no manual registration in `AppServiceProvider`).

### Route (`POST /api/orders`)

- Validates `product_id` (`required|exists:products,id`), `quantity` (`required|integer|min:1`), `customer_email` (`required|email`).
- Creates the `Order`, dispatches `OrderPlaced::dispatch($order)` **once**, and returns `201` JSON with the created order.

## Test Cases

- [ ] Stock changes within the request
- [ ] The email listener implements `ShouldQueue`
- [ ] Both are discovered without manual registration
- [ ] The event fires once
