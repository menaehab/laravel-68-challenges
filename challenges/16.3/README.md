# 16.3 Signed Webhook

**Topic:** Module 16: External Integrations & Resilience

## Purpose
Secure a webhook receiver by verifying HMAC-SHA256 signatures over timestamp + raw body, rejecting stale timestamps, deduplicating event IDs, and dispatching processing jobs.

## What You'll Learn
Constant-time signature verification with `hash_equals()`, replay-attack prevention via timestamp windows, idempotent webhook deduplication, and async webhook processing (202).

**Idea:** Secure the receiver.

**Statement:** Verify an HMAC over the timestamp and raw body with `hash_equals`.

## Detailed Contract

### Config, Schema, Model & Job
- Config: `config/webhooks.php`:
  - `secret`: HMAC signing secret (default `whsec_test_secret`).
  - `tolerance_seconds`: `300` (5 minutes).
- Table & Model: `webhook_events` (`App\Models\WebhookEvent`):
  - `id`, `event_id` (unique string), `type` (string), `payload` (json), `timestamps`.
- Job: `App\Jobs\ProcessWebhookEvent` (implements `ShouldQueue`, receives `WebhookEvent $webhookEvent`).

### Endpoint
- `POST /api/webhooks/partner` (`App\Http\Controllers\WebhookController@handle`)
- Required Headers:
  - `X-Timestamp`: Unix timestamp in seconds.
  - `X-Signature`: lowercase hex `hash_hmac('sha256', $timestamp . '.' . $rawBody, config('webhooks.secret'))`.
- Verification Rules:
  - Missing or non-numeric `X-Timestamp`, or `abs(now()->timestamp - (int) $timestamp) > config('webhooks.tolerance_seconds', 300)` -> return `401 Unauthorized`.
  - Missing `X-Signature` or `! hash_equals($expectedSignature, $providedSignature)` -> return `401 Unauthorized`.
  - Parse JSON body (`event_id`, `type`).
  - If `event_id` already exists in `webhook_events`: return `200 OK` (`{ "status": "duplicate" }`) without dispatching another job.
  - If `event_id` is new: persist `WebhookEvent`, dispatch `ProcessWebhookEvent`, and return `202 Accepted` (`{ "status": "accepted" }`).

## Test Cases
- [ ] Valid signature gives 202 and a job
- [ ] Bad signature or altered body gives 401
- [ ] Old timestamp gives 401
- [ ] A repeated event id gives 200 without another job
