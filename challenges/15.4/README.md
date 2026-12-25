# 15.4 Final Challenge: Bike Repair Shop

**Topic:** Module 15: Advanced Eloquent & Domain Modelling

## Purpose
Combine work-order state transitions with audit history, a pipeline-based multi-filter search, and an observer-maintained open work-order counter per mechanic.

## What You'll Learn
Integrating state machines, query pipelines, and model observers cleanly in a single domain-driven Laravel module.

**Idea:** State machine, pipeline and observer.

**Statement:** Work orders with states, search and an open-order counter per mechanic.

## Detailed Contract

### Schema, Enum & Models
- Enum: `App\Enums\WorkOrderStatus` (`string`-backed):
  - Open states (counted in `mechanic.open_orders_count`): `received`, `diagnosed`, `in_repair`, `ready`
  - Closed states: `picked_up`, `cancelled`
  - Allowed transitions:
    - `received` -> `diagnosed`, `cancelled`
    - `diagnosed` -> `in_repair`, `cancelled`
    - `in_repair` -> `ready`, `cancelled`
    - `ready` -> `picked_up`
    - `picked_up` -> *(none)*
    - `cancelled` -> *(none)*
- Exception: `App\Exceptions\InvalidWorkOrderTransitionException` (extends `\DomainException`).
- Tables:
  - `mechanics`: `id`, `name`, `open_orders_count` (unsigned int, default `0`), `timestamps`.
  - `work_orders`: `id`, `mechanic_id` (nullable FK -> `mechanics.id`), `customer_name`, `bike_model`, `status` (string, default `'received'`), `priority` (string, default `'normal'`), `timestamps`.
  - `work_order_histories`: `id`, `work_order_id` (FK -> `work_orders.id`), `from_status`, `to_status`, `changed_by` (nullable FK -> `users.id`), `note` (nullable string), `timestamps`.
- Models:
  - `App\Models\Mechanic`: `workOrders()` (`HasMany`).
  - `App\Models\WorkOrder`: observed by `App\Observers\WorkOrderObserver`; `mechanic()`, `histories()`, and:
    `public function transitionTo(WorkOrderStatus|string $target, ?User $actor = null, ?string $note = null): self`
  - `App\Models\WorkOrderHistory`: `workOrder()`, `actor()`.

### Observer (`App\Observers\WorkOrderObserver`)
- Keeps `mechanic.open_orders_count` accurate on create, status transition, mechanic reassignment, and delete.

### Search Pipeline & Endpoints
- Config: `config/work_order_filters.php` with stages for `status`, `mechanic_id`, `priority`, and `bike_model` (case-insensitive substring match).
- Payload DTO: `App\Filters\WorkOrderSearchPayload` (`Builder $query`, `array $filters`).
- `GET /api/work-orders` (`App\Http\Controllers\WorkOrderController@index`):
  - Runs `WorkOrder::query()` through `Pipeline` with stages from `config('work_order_filters', [])`.
  - Returns `200 OK` with `{ "data": [ ... ] }`.
- `POST /api/work-orders/{workOrder}/transition` (`App\Http\Controllers\WorkOrderController@transition`):
  - Body: `{ "status": "diagnosed", "note": "Bent derailleur" }`.
  - Calls `$workOrder->transitionTo($request->string('status'), $request->user(), $request->input('note'))`.
  - Returns `200 OK` with updated work order on success, or `422 Unprocessable Entity` on `InvalidWorkOrderTransitionException` without mutating state or counters.

## Test Cases
- [ ] The counter is correct after every transition
- [ ] A forbidden transition changes nothing
- [ ] Search with several filters works
- [ ] History records `from`, `to` and `who`
