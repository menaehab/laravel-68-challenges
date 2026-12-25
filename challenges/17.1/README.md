# 17.1 Readiness Endpoint

**Topic:** Module 17: Architecture & Testing Capstone

## Purpose
Build `/live` (zero-I/O liveness probe) and `/ready` (checking DB, cache, queue, migrations, and downstream service) with structured per-check timings and 200/degraded/503 responses.

## What You'll Learn
Designing production-grade Kubernetes/load-balancer health probes, distinguishing critical vs non-critical dependencies, measuring check durations, and avoiding secret leaks.

**Idea:** Application health.

**Statement:** `/ready` checks database, cache, queue, migrations and a downstream service, and `/live` does no I/O.

## Detailed Contract

### Config
- `config/health.php`:
  - `downstream_url`: default `https://downstream.example.test/health`
  - `downstream_token`: secret bearer token sent to the downstream service (MUST NEVER appear in `/ready` responses).

### Endpoints (`routes/web.php`)
1. `GET /live` (`App\Http\Controllers\HealthController@live`)
   - Performs **zero** I/O (no DB queries, no cache access, no HTTP calls).
   - Returns `200 OK`:
     ```json
     { "status": "ok" }
     ```

2. `GET /ready` (`App\Http\Controllers\HealthController@ready`)
   - Runs 5 checks:
     - **Critical:** `database`, `cache`, `queue`, `migrations`
     - **Non-critical:** `downstream` (HTTP GET to `config('health.downstream_url')` with `Bearer config('health.downstream_token')`)
   - Response JSON shape:
     ```json
     {
       "status": "ok",
       "checks": {
         "database": { "status": "ok", "duration_ms": 1.2, "message": "Connected" },
         "cache": { "status": "ok", "duration_ms": 0.4, "message": "Read/write ok" },
         "queue": { "status": "ok", "duration_ms": 0.2, "message": "Queue reachable" },
         "migrations": { "status": "ok", "duration_ms": 0.9, "message": "No pending migrations" },
         "downstream": { "status": "ok", "duration_ms": 15.3, "message": "Reachable" }
       }
     }
     ```
   - HTTP Status & Overall `status`:
     - All checks `ok` -> `200 OK`, `"status": "ok"`.
     - All critical checks `ok`, non-critical (`downstream`) `fail` -> `200 OK`, `"status": "degraded"`.
     - Any critical check `fail` -> `503 Service Unavailable`, `"status": "unhealthy"`.
   - **Security:** Never expose exception stack traces, connection passwords, `APP_KEY`, or `health.downstream_token` in the response body.

## Test Cases
- [ ] All healthy gives 200 with status, duration and message per check
- [ ] A critical failure gives 503
- [ ] A non-critical failure gives 200 degraded
- [ ] No secrets in the response
- [ ] `/live` runs zero queries
