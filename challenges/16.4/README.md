# 16.4 Final Challenge: Hotel Channel Manager

**Topic:** Module 16: External Integrations & Resilience

## Purpose
Integrate resumable room syncing, stale-resilient cached availability lookups, and signed idempotent booking webhooks while blocking stray HTTP requests in tests.

## What You'll Learn
Combining resilient external API ingestion, caching/invalidation, secure webhooks, and `Http::preventStrayRequests()` in a realistic integration module.

**Idea:** Import, cache and webhook.

**Statement:** Sync rooms, read availability from cache and receive bookings by webhook.

## Detailed Contract

### Config, Schema & Models
- Config: `config/channel_manager.php`:
  - `base_url`: default `https://channel.example.test/api`
  - `webhook_secret`: default `chsec_test_secret`
  - `tolerance_seconds`: `300`
  - `fresh_seconds`: `300`
  - `stale_seconds`: `3600`
- Tables & Models:
  - `rooms` (`App\Models\Room`): `id`, `partner_id` (unique string), `name`, `total_units` (unsigned int), `timestamps`.
  - `channel_bookings` (`App\Models\ChannelBooking`): `id`, `event_id` (unique string), `room_id` (FK -> `rooms.id`), `guest_name`, `units` (unsigned int, default `1`), `check_in` (date), `check_out` (date), `timestamps`.
  - `sync_checkpoints` (`App\Models\SyncCheckpoint`): `id`, `name` (unique string), `cursor` (nullable string), `timestamps`.

### 1. Resumable Room Import
- Command: `channel:sync-rooms {--max-pages=}` (`App\Console\Commands\SyncRoomsCommand`)
- Walks `GET {base_url}/rooms` (`?cursor=...`), upserts `Room` by `partner_id`, saves checkpoint under `name = 'rooms'`.
- Returns `0` when complete, `1` on HTTP failure (preserving last checkpoint), `2` when paused at `--max-pages`.

### 2. Stale-While-Revalidate Availability Cache
- Endpoint: `GET /api/rooms/{room}/availability` (`App\Http\Controllers\RoomAvailabilityController@show`)
- Fetches `GET {base_url}/rooms/{room.partner_id}/availability` returning `{ "available_units": 5 }`.
- Fresh for 5 minutes (`fresh_seconds`); stale fallback up to 1 hour (`stale_seconds`) with `degraded: true`; `503` if unavailable beyond 1 hour or cold cache.
- Response `200 OK`:
  ```json
  {
    "room_id": 1,
    "partner_id": "rm-101",
    "available_units": 5,
    "degraded": false
  }
  ```

### 3. Signed Booking Webhook
- Endpoint: `POST /api/webhooks/channel/bookings` (`App\Http\Controllers\ChannelWebhookController@store`)
- Verifies `X-Timestamp` (within `tolerance_seconds`) and `X-Signature` (`hash_hmac('sha256', $timestamp.'.'.$rawBody, config('channel_manager.webhook_secret'))` with `hash_equals`). Invalid -> `401`.
- Payload JSON:
  ```json
  {
    "event_id": "bk_evt_1",
    "room_partner_id": "rm-101",
    "guest_name": "Ada Lovelace",
    "units": 2,
    "check_in": "2026-06-01",
    "check_out": "2026-06-04"
  }
  ```
- Deduplicates by `event_id`: repeated `event_id` returns `200 OK` without creating a duplicate booking or decrementing availability again.
- New `event_id`: stores `ChannelBooking`, updates/decrements cached availability for that room (or invalidates it so the next read reflects the reduced availability), and returns `202 Accepted`.

## Test Cases
- [ ] A repeated booking is stored once
- [ ] Availability updates after a booking
- [ ] A partner outage returns stale data
- [ ] The import resumes
- [ ] No real HTTP calls (`Http::preventStrayRequests()`)
