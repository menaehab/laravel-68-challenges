# 17.3 Batch Command

**Topic:** Module 17: Architecture & Testing Capstone

## Purpose
Create a safe `renew:subscriptions` console command featuring distributed locking, chunked processing, `--dry-run`, per-record failure isolation, and idempotent re-runs.

## What You'll Learn
Building production-safe batch Artisan commands with overlap locks, error isolation, non-zero exit codes on partial failure, dry-run support, and idempotency.

**Idea:** A safe console command.

**Statement:** `renew:subscriptions` with a lock, chunking and `--dry-run`.

## Detailed Contract

### Schema, Models & Service
- `subscriptions` (`App\Models\Subscription`): `id`, `user_id` (FK -> `users.id`), `plan_name`, `amount_cents` (unsigned int), `status` (`active`|`past_due`|`cancelled`), `renews_at` (timestamp), `last_renewed_at` (timestamp, nullable), `timestamps`.
- `renewal_invoices` (`App\Models\RenewalInvoice`): `id`, `subscription_id` (FK -> `subscriptions.id`), `amount_cents` (unsigned int), `period_end` (timestamp), `timestamps`.
- `App\Services\BillingGateway`: resolved from the container with `chargeSubscription(Subscription $subscription): void`.

### Artisan Command
- Signature: `renew:subscriptions {--dry-run} {--chunk=50}` (`App\Console\Commands\RenewSubscriptionsCommand`)
- Behaviour:
  - Acquires an atomic cache lock named `renew:subscriptions` (`Cache::lock('renew:subscriptions', 60)->get()`).
    - If the lock is already held by another run, logs a message, processes **zero** subscriptions, and returns exit code `2` (`self::EXIT_LOCKED`).
    - Always releases the lock in a `finally` block.
  - Selects due subscriptions (`status = 'active'` and `renews_at <= now()`) in chunks (`chunkById((int) $this->option('chunk'))`).
  - When `--dry-run` is passed:
    - Reports how many subscriptions would be renewed.
    - Makes **zero** calls to `BillingGateway::chargeSubscription()`, creates **zero** invoices, and modifies **zero** subscriptions.
    - Returns `0` (`Command::SUCCESS`).
  - During a normal run:
    - Processes each subscription inside its own `try/catch` so a single failure does not abort the remaining records.
    - On success (inside `DB::transaction`): calls `BillingGateway::chargeSubscription($sub)`, creates a `RenewalInvoice` (`period_end = $newRenewsAt`), advances `$sub->renews_at` by 1 month, sets `$sub->last_renewed_at = now()`, and saves.
    - On failure: catches the exception, records the failure count, leaves that subscription without an invoice (and does not advance `renews_at`), and continues to the next record.
    - Returns `0` (`Command::SUCCESS`) if zero failures occurred, or `1` (`Command::FAILURE`) if one or more subscriptions failed.
  - Running the command a second time immediately does not renew already-renewed subscriptions again.

## Test Cases
- [ ] `--dry-run` changes nothing
- [ ] One failed record does not stop the rest
- [ ] Non-zero exit code on any failure
- [ ] Only one of two parallel runs executes
- [ ] A second run does not renew again
