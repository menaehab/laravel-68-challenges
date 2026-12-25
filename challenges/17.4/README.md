# 17.4 Final Challenge: Meal Kit Subscriptions

**Topic:** Module 17: Architecture & Testing Capstone

## Purpose
Deliver the closing capstone combining idempotent meal-kit renewal commands, backlog-aware readiness checks, and learner-authored factories and tests.

## What You'll Learn
Bringing together architecture, operational readiness, safe batch processing, and test-driven confidence across an entire Laravel system.

**Idea:** The closing project.

**Statement:** Renew subscriptions with readiness checks and learner-written tests.

## Detailed Contract

### Config, Schema, Models & Service
- Config: `config/mealkit.php`:
  - `backlog_threshold_hours`: `24` (active subscriptions overdue by more than this many hours count as backlog).
  - `max_backlog`: `0` (if backlog count > `max_backlog`, `/ready` marks `backlog` as `fail` and returns `503`).
- Tables & Models:
  - `meal_plans` (`App\Models\MealPlan`, `HasFactory`): `id`, `name`, `slug` (unique), `price_cents` (unsigned int), `meals_per_week` (unsigned tinyint), `timestamps`.
  - `meal_subscriptions` (`App\Models\MealSubscription`, `HasFactory`): `id`, `user_id` (FK -> `users.id`), `meal_plan_id` (FK -> `meal_plans.id`), `status` (`active`|`paused`|`past_due`|`cancelled`), `next_delivery_at` (timestamp), `last_renewed_at` (timestamp nullable), `timestamps`.
  - `meal_renewals` (`App\Models\MealRenewal`): `id`, `meal_subscription_id` (FK -> `meal_subscriptions.id`), `amount_cents` (unsigned int), `delivery_date` (date), `timestamps` — unique index on `['meal_subscription_id', 'delivery_date']`.
- Service: `App\Services\MealBillingGateway` with `charge(MealSubscription $subscription): void`.

### 1. Factories (Used by Hidden Tests!)
- `Database\Factories\MealPlanFactory`:
  - Valid defaults (`name`, unique `slug`, `price_cents`, `meals_per_week`).
  - States: `standard()` (`meals_per_week = 3`), `family()` (`meals_per_week = 5`).
- `Database\Factories\MealSubscriptionFactory`:
  - Valid defaults with `user_id => User::factory()` and `meal_plan_id => MealPlan::factory()`.
  - States:
    - `active()` (`status = 'active'`, `next_delivery_at` in the future)
    - `due()` (`status = 'active'`, `next_delivery_at` in the past, e.g. 2 hours ago)
    - `overdue()` (`status = 'active'`, `next_delivery_at` older than 24 hours, e.g. 48 hours ago)
    - `paused()` (`status = 'paused'`)
    - `cancelled()` (`status = 'cancelled'`)

### 2. Batch Renewal Command
- Signature: `mealkit:renew {--dry-run} {--chunk=50}` (`App\Console\Commands\RenewMealKitsCommand`)
- Acquires cache lock `mealkit:renew` (returns exit code `2` if already locked).
- Processes due active subscriptions (`status = 'active'` and `next_delivery_at <= now()`) in chunks (`chunkById`).
- Prevents duplicate renewals for the same `(meal_subscription_id, delivery_date)` and advances `next_delivery_at` by 1 week (`addWeek()`).
- Isolates per-subscription failures so one failure does not stop the rest.
- Outputs a JSON report line to stdout containing:
  `{"processed": N, "renewed": M, "failed": F, "dry_run": false}`
- Exit code: `0` when `failed === 0`, `1` when `failed > 0`, `2` when locked.

### 3. Readiness & Liveness Endpoints (`routes/web.php`)
- `GET /live` (`App\Http\Controllers\MealKitReadinessController@live`): zero I/O, returns `200` `{"status":"ok"}`.
- `GET /ready` (`App\Http\Controllers\MealKitReadinessController@ready`):
  - Checks `database`, `cache`, and `backlog` (counts active `meal_subscriptions` with `next_delivery_at < now()->subHours(config('mealkit.backlog_threshold_hours', 24))`).
  - Returns `200` `{"status":"ok","checks":{...}}` when healthy, or `503` `{"status":"unhealthy","checks":{...}}` when `backlog` exceeds `max_backlog` or DB/cache fails.

### 4. Learner Tests
- Write independent, order-safe tests in `tests/Feature/MealKitLearnerTest.php` covering renewals, dry-run, backlog detection, and factories.

## Test Cases
- [ ] Hidden tests build data with the learner's factories
- [ ] A random-order rerun passes
- [ ] No duplicate renewals
- [ ] Report and exit code are correct
- [ ] Readiness detects a backlog
