# 17.2 Test Suite

**Topic:** Module 17: Architecture & Testing Capstone

## Purpose
Author rich model factories (with states and relationships) and an isolated, order-independent feature test suite for a provided subscription application.

## What You'll Learn
Writing maintainable Laravel factories and states, designing deterministic tests that pass in random order and individually, and catching regressions (mutation resistance).

**Idea:** The learner writes the tests.

**Statement:** Write factories with states and relationships, and feature tests for a provided subscription system.

## Detailed Contract

### Provided Working System
- Tables & Models (already implemented in `starter/`):
  - `plans` (`App\Models\Plan`): `id`, `name`, `slug` (unique), `price_cents`, `interval` (`monthly`|`yearly`).
  - `subscriptions` (`App\Models\Subscription`): `id`, `user_id`, `plan_id`, `status` (`trialing`|`active`|`past_due`|`cancelled`), `trial_ends_at`, `renews_at`, `cancelled_at`.
- Working API endpoints (`routes/api.php` + `SubscriptionController`):
  - `GET /api/subscriptions` (auth required): lists the authenticated user's subscriptions.
  - `POST /api/subscriptions` (auth required, `{ "plan_id": 1 }`): creates an `active` subscription (`201`), or returns `422` if the user already has an `active` or `trialing` subscription.
  - `POST /api/subscriptions/{subscription}/cancel` (auth required): returns `403` if the subscription belongs to another user, `422` if already `cancelled`, otherwise sets `status = 'cancelled'` and `cancelled_at = now()` (`200`).

### Your Tasks
1. Complete `database/factories/PlanFactory.php`:
   - Valid default attributes (`name`, unique `slug`, `price_cents`, `interval`).
   - States: `monthly()` (`interval = 'monthly'`), `yearly()` (`interval = 'yearly'`).
2. Complete `database/factories/SubscriptionFactory.php`:
   - Valid default attributes with `user_id => User::factory()` and `plan_id => Plan::factory()`.
   - States: `active()`, `trialing()`, `pastDue()`, `cancelled()`.
3. Complete `tests/Feature/SubscriptionSystemTest.php`:
   - Write independent, order-agnostic feature tests covering:
     - Listing only the authenticated user's subscriptions.
     - Creating a subscription (`201`) and preventing duplicate active/trialing subscriptions (`422`).
     - Cancelling own subscription (`200`), rejecting cancelling an already-cancelled subscription (`422`), and rejecting cancelling another user's subscription (`403`).
     - Unauthenticated access (`401`).
   - Every test must pass alone, in random order, and fail if the controller logic is broken (mutants).

## Test Cases
- [ ] Passes on the correct app
- [ ] Passes in random order
- [ ] Each test passes alone
- [ ] Fails on broken copies (mutants)
