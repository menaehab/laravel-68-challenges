# Laravel 68 Challenges

> Created by **Mena Ehab**

One template repository with a single Laravel workspace. Solve one challenge at a time — the `./challenge` CLI tool saves your solution, cleans the workspace back to `base/`, runs `migrate:fresh`, and loads the next challenge (including its instructions in `workspace/CHALLENGE.md`).

## Repository Structure

- `base/` — Clean Laravel 13 project (do not edit while solving challenges).
- `challenges/` — 68 folders (`1.1` through `17.4`), each with `README.md`, `starter/`, and `tests/`. Do not edit.
- `workspace/` — The active Laravel project where you write your solutions.
- `solutions/` — Your completed solutions, saved automatically on `./challenge next`.
- `progress.json` — Tracks your current and completed challenges.
- `challenge` (`challenge.cmd` on Windows) — Standalone PHP CLI tool outside `workspace/`, so it works even if your code breaks Laravel.
- `tools/tests/ChallengeCliTest.php` — Automated test suite for the `./challenge` CLI tool.

## Quick Start

Requires PHP 8.3+ and Composer (local setup such as Laragon, Herd, Valet, or PHP CLI).

```bash
# Windows PowerShell / CMD
php challenge start 1.1
php challenge test
php challenge next

# Git Bash / Linux / macOS
./challenge start 1.1
./challenge test
./challenge next
```

## Commands

| Command | Description |
| --- | --- |
| `./challenge start <id>` | Load challenge `<id>` (e.g. `1.1`) starter files and tests into `workspace/`. |
| `./challenge test` | Run the current challenge's test suite (`php artisan test` in `workspace/`). |
| `./challenge next` | Run tests; if they pass, save your solution to `solutions/<id>/`, restore `workspace/` from `base/`, run `migrate:fresh`, and load the next challenge. |
| `./challenge reset` | Restart the current challenge from its starter state (asks for confirmation). |
| `./challenge status` | Show the active challenge and completion count. |
| `./challenge list` | List all 68 challenges with completion status. |

## Safety Rules

1. The workspace is never cleaned before the solution is saved successfully.
2. Cleaning restores `workspace/` to the exact `base/` state (preserving only `vendor/`, `.env`, and `node_modules/`).
3. `php artisan migrate:fresh` runs automatically after restoring `workspace/`.
4. Starting another challenge while one is unfinished saves it first and asks for confirmation.

## Running CLI Tool Tests

```bash
php tools/tests/ChallengeCliTest.php
```

## Full Curriculum: 17 Topics & 68 Challenges

### Module 1: Routing & Controllers

#### [1.1 — Bookstore Catalogue API](challenges/1.1/README.md)
- **Topic:** Module 1: Routing & Controllers
- **Purpose:** Build a RESTful book catalogue API with endpoints to list books sorted by title, fetch a single book by ID, and create new books.
- **What You'll Learn:** Wiring API routes to controller actions, implicit route model binding, basic Eloquent querying and creation, and returning proper HTTP status codes (200, 201, 404, 405).

#### [1.2 — Named Routes & Constraints](challenges/1.2/README.md)
- **Topic:** Module 1: Routing & Controllers
- **Purpose:** Define strictly constrained book lookup routes (numeric IDs and 13-digit ISBNs) and permanently redirect a legacy catalogue URL to the current endpoint.
- **What You'll Learn:** Naming routes for URL generation with `route()`, applying regex/helper route parameter constraints (`whereNumber`, `where`), and configuring HTTP 301 permanent redirects.

#### [1.3 — Invokable Search](challenges/1.3/README.md)
- **Topic:** Module 1: Routing & Controllers
- **Purpose:** Implement a dedicated single-action search endpoint for filtering books by partial title and maximum price without conflicting with the `{book}` show route.
- **What You'll Learn:** Creating invokable (`__invoke`) controllers, reading and validating query string parameters, returning 422 on invalid input, and ordering static routes before dynamic parameter routes.

#### [1.4 — Final Challenge: Lending Library](challenges/1.4/README.md)
- **Topic:** Module 1: Routing & Controllers
- **Purpose:** Build a complete library members and loans API supporting nested member-loan lookups, creating loans, returning loans via PATCH, and an overdue report.
- **What You'll Learn:** Combining nested routes, scoped route model binding, named routes, PATCH state updates, invokable reporting controllers, and input validation in one cohesive module.


### Module 2: Eloquent Models & Migrations

#### [2.1 — Gym Membership Records](challenges/2.1/README.md)
- **Topic:** Module 2: Eloquent Models & Migrations
- **Purpose:** Design and migrate `plans` and `members` tables with foreign key integrity, unique emails, default active status, and Eloquent model relationships.
- **What You'll Learn:** Writing reversible migrations (`up`/`down`), defining foreign key constraints, unique indexes, column defaults, and setting up a `belongsTo` Eloquent relationship.

#### [2.2 — Casts & Fillable](challenges/2.2/README.md)
- **Topic:** Module 2: Eloquent Models & Migrations
- **Purpose:** Configure a `Product` model so dates, booleans, 2-decimal prices, and JSON specs are properly typed while preventing mass-assignment of protected flags like `is_featured`.
- **What You'll Learn:** Using Eloquent attribute casting (`date`, `boolean`, `decimal:2`, `array`) and enforcing mass-assignment protection via `$fillable`.

#### [2.3 — Accessors & Mutators](challenges/2.3/README.md)
- **Topic:** Module 2: Eloquent Models & Migrations
- **Purpose:** Normalize incoming `Contact` data (lowercased/trimmed email and digits-only phone) on write and expose a clean computed `full_name` attribute on read.
- **What You'll Learn:** Writing modern Laravel `Attribute::make()` accessors and mutators, sanitizing data before database persistence, and safely handling `null` values.

#### [2.4 — Final Challenge: Clinic Records](challenges/2.4/README.md)
- **Topic:** Module 2: Eloquent Models & Migrations
- **Purpose:** Build `Patient` and `Visit` models with auto-generated immutable patient codes, cascading visit cleanup on delete, and a composite database index.
- **What You'll Learn:** Using Eloquent model lifecycle hooks (`creating`, `updating`, `deleting`), preventing updates to immutable attributes, creating composite indexes, and writing clean rollbacks.


### Module 3: Eloquent Relationships

#### [3.1 — Authors & Books](challenges/3.1/README.md)
- **Topic:** Module 3: Eloquent Relationships
- **Purpose:** Connect `Author` and `Book` through a non-conventional `writer_id` foreign key and prevent deleting authors who still have books.
- **What You'll Learn:** Defining `hasMany` and `belongsTo` with explicit foreign key names and enforcing database-level `restrictOnDelete()` referential integrity.

#### [3.2 — Playlist Tracks](challenges/3.2/README.md)
- **Topic:** Module 3: Eloquent Relationships
- **Purpose:** Manage ordered tracks inside playlists with endpoints to attach, reorder, and detach tracks without creating duplicate pivot rows or deleting the underlying tracks.
- **What You'll Learn:** Configuring `belongsToMany` with extra pivot columns (`withPivot`), preventing duplicates (`syncWithoutDetaching`), updating pivot data (`updateExistingPivot`), and safe `detach()`.

#### [3.3 — Departments & Parking](challenges/3.3/README.md)
- **Topic:** Module 3: Eloquent Relationships
- **Purpose:** Display a department with its employee count and all parking spots assigned to its employees, including employees without a spot.
- **What You'll Learn:** Using optional `hasOne`, traversing intermediate models with `hasManyThrough`, aggregating with `withCount()`, and keeping database query counts fixed.

#### [3.4 — Final Challenge: Cooking School](challenges/3.4/README.md)
- **Topic:** Module 3: Eloquent Relationships
- **Purpose:** Model a full cooking school domain spanning campuses, chefs, optional chef profiles, cooking classes, and student bookings with pivot status and payment amounts.
- **What You'll Learn:** Combining `belongsTo`, `hasOne`, `hasMany`, `hasManyThrough`, `belongsToMany` with pivot fields, delete restrictions, and `withCount` in a realistic multi-table schema.


### Module 4: Query Builder & Retrieval

#### [4.1 — Optional Filters](challenges/4.1/README.md)
- **Topic:** Module 4: Query Builder & Retrieval
- **Purpose:** Build a job listing endpoint that dynamically filters by city, job type, and minimum salary only when each query parameter is provided.
- **What You'll Learn:** Applying conditional query clauses cleanly with `when()`, distinguishing `0` from empty/missing values, and combining multiple optional `AND` filters.

#### [4.2 — Safe Sorting](challenges/4.2/README.md)
- **Topic:** Module 4: Query Builder & Retrieval
- **Purpose:** Allow clients to sort job listings by a strict whitelist of columns and directions while rejecting invalid or malicious inputs and breaking ties deterministically.
- **What You'll Learn:** Preventing SQL injection in dynamic `ORDER BY` clauses using strict whitelists, returning 422 on invalid sort parameters, and adding deterministic secondary ordering by `id`.

#### [4.3 — Sales Aggregation](challenges/4.3/README.md)
- **Topic:** Module 4: Query Builder & Retrieval
- **Purpose:** Generate a per-branch sales report (count, total, average, and largest sale) for a requested date range in a single SQL query.
- **What You'll Learn:** Writing SQL aggregate queries (`COUNT`, `SUM`, `AVG`, `MAX`) with `GROUP BY`, handling inclusive end-of-day date ranges, and validating date boundaries.

#### [4.4 — Final Challenge: Used Car Marketplace](challenges/4.4/README.md)
- **Topic:** Module 4: Query Builder & Retrieval
- **Purpose:** Combine filtered car search, whitelisted sorting, capped pagination (`per_page <= 50`), and a single-query per-dealer sales summary report.
- **What You'll Learn:** Integrating conditional filtering, safe sorting, paginator query-string preservation (`withQueryString`), pagination limits, and grouped SQL reporting.


### Module 5: Collections & Data Transformation

#### [5.1 — Invoice Totals](challenges/5.1/README.md)
- **Topic:** Module 5: Collections & Data Transformation
- **Purpose:** Compute the total, average, and largest paid invoice from a dataset while excluding cancelled invoices and avoiding imperative loops.
- **What You'll Learn:** Transforming datasets declaratively with Laravel Collection methods (`filter`, `map`, `sum`, `avg`, `max`), handling empty collections safely, and rounding decimals.

#### [5.2 — Grade Report](challenges/5.2/README.md)
- **Topic:** Module 5: Collections & Data Transformation
- **Purpose:** Produce a nested student grade report grouped by class and subject where every known subject appears with deterministic ordering even if it has zero grades.
- **What You'll Learn:** Building multi-level `groupBy` pipelines, guaranteeing stable sorted keys regardless of input order, and filling missing categories with zeroed defaults.

#### [5.3 — Tag & Stock Cleanup](challenges/5.3/README.md)
- **Topic:** Module 5: Collections & Data Transformation
- **Purpose:** Flatten nested order items, deduplicate products, split in-stock items from short-stock items, and divide short items into batches of 10.
- **What You'll Learn:** Chaining `flatMap`, `unique`, `partition`, `pluck`, `chunk`, and `values()` to normalize nested structures and maintain sequential array keys.

#### [5.4 — Final Challenge: Farm Cooperative Dashboard](challenges/5.4/README.md)
- **Topic:** Module 5: Collections & Data Transformation
- **Purpose:** Transform raw farmer delivery records into a net-value summary after deductions, a region-by-month report, and an inventory restock plan using pure collections.
- **What You'll Learn:** Composing complex multi-output data pipelines purely with Laravel Collections without `for`/`foreach`/`while` loops, while safely handling empty inputs.


### Module 6: Validation & Form Requests

#### [6.1 — Signup Rules](challenges/6.1/README.md)
- **Topic:** Module 6: Validation & Form Requests
- **Purpose:** Validate user registration payloads with name length bounds, unique emails, confirmed passwords, and optional Egyptian phone numbers.
- **What You'll Learn:** Applying Laravel inline validation rules (`min`, `max`, `email`, `unique`, `confirmed`, `nullable`, `regex`) and returning 201 on valid creation or 422 on failure.

#### [6.2 — Shared Form Request](challenges/6.2/README.md)
- **Topic:** Module 6: Validation & Form Requests
- **Purpose:** Reuse a single `SaveProductRequest` for both creating and updating products, ignoring the current product ID in unique SKU checks and authorizing only the owner.
- **What You'll Learn:** Encapsulating authorization (`authorize()`) and validation (`Rule::unique()->ignore()`) in Form Requests and persisting strictly `$request->validated()`.

#### [6.3 — Custom Rule & Messages](challenges/6.3/README.md)
- **Topic:** Module 6: Validation & Form Requests
- **Purpose:** Implement a reusable `EgyptianNationalId` validation rule that checks 14 digits and a valid embedded birth date, paired with `bail` and friendly attribute names.
- **What You'll Learn:** Building custom `ValidationRule` classes, using `bail` to stop at the first failure per field, and customizing validation messages and attribute names.

#### [6.4 — Final Challenge: Tutoring Marketplace](challenges/6.4/README.md)
- **Topic:** Module 6: Validation & Form Requests
- **Purpose:** Validate tutor registration, profile updates, and lesson booking requests (future start time, 60 or 90 minute duration, and a subject the tutor actually teaches).
- **What You'll Learn:** Combining Form Requests, custom domain rules, `Rule::in`, date comparison rules, unique-ignore updates, and guaranteeing zero database writes on validation failure.


### Module 7: Eloquent Scopes, Casts & Soft Deletes

#### [7.1 — Local Scopes](challenges/7.1/README.md)
- **Topic:** Module 7: Eloquent Scopes, Casts & Soft Deletes
- **Purpose:** Add chainable query scopes (`upcoming`, `inCity`, `cheaperThan`) to an `Event` model that compose cleanly in any order.
- **What You'll Learn:** Writing reusable Eloquent local scopes with parameters and grouping conditions properly so `orWhere` clauses cannot leak across chained scopes.

#### [7.2 — Global Scope](challenges/7.2/README.md)
- **Topic:** Module 7: Eloquent Scopes, Casts & Soft Deletes
- **Purpose:** Automatically hide draft articles across all standard queries and relationships via `PublishedScope`, while giving admins an explicit bypass endpoint.
- **What You'll Learn:** Implementing and registering Eloquent Global Scopes and bypassing them intentionally with `withoutGlobalScope()` when needed.

#### [7.3 — Money Cast](challenges/7.3/README.md)
- **Topic:** Module 7: Eloquent Scopes, Casts & Soft Deletes
- **Purpose:** Create an immutable `Money` value object backed by integer piasters and a custom `MoneyCast` so currency arithmetic is exact with no floating-point drift.
- **What You'll Learn:** Designing immutable value objects, implementing Eloquent `CastsAttributes`, storing monetary values as integers, and validating currency/type mismatches.

#### [7.4 — Final Challenge: Design Template Storefront](challenges/7.4/README.md)
- **Topic:** Module 7: Eloquent Scopes, Casts & Soft Deletes
- **Purpose:** Build a template storefront with soft-deleted designers (hiding their templates until restored), admin trash management, permanent force-delete, and piaster-exact cart totals.
- **What You'll Learn:** Integrating `SoftDeletes` (`trashed`, `restore`, `forceDelete`), scopes that respect soft-deleted parents, and custom `Money` casts in one application.


### Module 8: API Resources & Response Shaping

#### [8.1 — Member Resource](challenges/8.1/README.md)
- **Topic:** Module 8: API Resources & Response Shaping
- **Purpose:** Shape member API responses through `MemberResource` so only `id`, `full_name`, and formatted `joined_at` are exposed while hiding sensitive fields.
- **What You'll Learn:** Creating Eloquent API Resources (`JsonResource`), formatting dates consistently, preventing accidental leakage of internal columns, and wrapping collections in `data`.

#### [8.2 — Paginated Collection](challenges/8.2/README.md)
- **Topic:** Module 8: API Resources & Response Shaping
- **Purpose:** Return a paginated orders collection with standard `data`, `links`, and `meta` plus a `total_value` aggregate computed across the entire filtered dataset.
- **What You'll Learn:** Building `ResourceCollection` classes over Laravel paginators and attaching cross-page metadata using `additional()` / `with()`.

#### [8.3 — Error Envelope](challenges/8.3/README.md)
- **Topic:** Module 8: API Resources & Response Shaping
- **Purpose:** Standardize all API error responses (401, 403, 404, 422, 500) into a single `{error: {code, message, details}}` JSON envelope without leaking internals.
- **What You'll Learn:** Customizing Laravel exception rendering in `bootstrap/app.php`, formatting validation details cleanly, and sanitizing 500 server errors.

#### [8.4 — Final Challenge: Wholesale Supplier](challenges/8.4/README.md)
- **Topic:** Module 8: API Resources & Response Shaping
- **Purpose:** Expose wholesale products and orders with role-conditional `margin` fields, `whenLoaded` customer nesting, zero lazy loading, and the shared error envelope.
- **What You'll Learn:** Using conditional resource attributes (`when`, `whenLoaded`), preventing N+1 queries with eager loading and `Model::preventLazyLoading()`, and unifying API response contracts.


### Module 9: Authentication & Authorization

#### [9.1 — Personal Access Tokens](challenges/9.1/README.md)
- **Topic:** Module 9: Authentication & Authorization
- **Purpose:** Implement Sanctum token login with scoped abilities and logout that revokes only the current device token.
- **What You'll Learn:** Issuing Sanctum personal access tokens with abilities, protecting routes with `auth:sanctum` and ability checks, and revoking `currentAccessToken()` selectively.

#### [9.2 — Note Policy](challenges/9.2/README.md)
- **Topic:** Module 9: Authentication & Authorization
- **Purpose:** Authorize note viewing, updating, and deleting so only the note owner or an admin can access a note, returning 403 for strangers and 404 for missing records.
- **What You'll Learn:** Writing Laravel Policies with ownership checks and admin overrides (`before()`), and distinguishing 403 Forbidden from 404 Not Found.

#### [9.3 — Role Middleware Group](challenges/9.3/README.md)
- **Topic:** Module 9: Authentication & Authorization
- **Purpose:** Protect an entire `/admin` route group with a custom role middleware so guests receive 401, regular users receive 403, and admins receive 200.
- **What You'll Learn:** Creating and aliasing custom route middleware in Laravel 13, applying middleware to route groups by default, and verifying route protection programmatically.

#### [9.4 — Final Challenge: Recipe Community](challenges/9.4/README.md)
- **Topic:** Module 9: Authentication & Authorization
- **Purpose:** Combine Sanctum token abilities (`recipes:read`, `recipes:write`), ownership policies, and moderator-only moderation routes in a recipe community API.
- **What You'll Learn:** Layering authentication, token ability enforcement, resource policies, and role-based middleware together without authorization gaps.


### Module 10: Middleware & Rate Limiting

#### [10.1 — Correlation ID](challenges/10.1/README.md)
- **Topic:** Module 10: Middleware & Rate Limiting
- **Purpose:** Attach middleware to the API group that propagates or generates an `X-Correlation-Id` header and writes exactly one structured log entry per request, even on 500 errors.
- **What You'll Learn:** Writing request/response middleware, storing metadata in request attributes, logging request duration and status reliably, and preserving headers on unhandled exceptions.

#### [10.2 — Named Rate Limiter](challenges/10.2/README.md)
- **Topic:** Module 10: Middleware & Rate Limiting
- **Purpose:** Configure a named `exports` rate limiter capped at 5 requests per minute per user or IP and apply it exclusively to the export route.
- **What You'll Learn:** Defining named limiters with `RateLimiter::for()`, scoping limits per user/IP, verifying `429 Too Many Requests` + `Retry-After` headers, and testing time travel.

#### [10.3 — Conditional GET](challenges/10.3/README.md)
- **Topic:** Module 10: Middleware & Rate Limiting
- **Purpose:** Compute a version-based ETag using one lightweight aggregate query, return `304 Not Modified` without loading full records when unchanged, and set `Cache-Control` from config.
- **What You'll Learn:** Implementing HTTP caching (`ETag`, `If-None-Match`, `304`, `Cache-Control`), invalidating ETags on updates/deletes, and saving database/bandwidth work on cache hits.

#### [10.4 — Final Challenge: Transit Timetable](challenges/10.4/README.md)
- **Topic:** Module 10: Middleware & Rate Limiting
- **Purpose:** Build a station timetable API combining Correlation ID tracing, rate limiting, and ETag conditional GET in the proper middleware execution order.
- **What You'll Learn:** Ordering middleware so 429 and 304 responses still carry `X-Correlation-Id` and log once while avoiding unnecessary database payload queries.


### Module 11: Service Container & Dependency Injection

#### [11.1 — Interface Binding](challenges/11.1/README.md)
- **Topic:** Module 11: Service Container & Dependency Injection
- **Purpose:** Define a `PaymentGateway` contract, bind a concrete implementation in the service container, and inject the interface into the payment controller.
- **What You'll Learn:** Programming to interfaces, binding contracts in `AppServiceProvider`, using constructor dependency injection, and swapping fakes in tests.

#### [11.2 — Settings Singleton](challenges/11.2/README.md)
- **Topic:** Module 11: Service Container & Dependency Injection
- **Purpose:** Build a request-scoped `SettingsService` that loads database settings once per request, provides typed `getInt`/`getBool` defaults, and supports in-memory request overrides.
- **What You'll Learn:** Understanding `scoped()` vs `singleton()` container lifetimes, memoizing database reads per request, and preventing state leakage across requests.

#### [11.3 — Contextual Binding](challenges/11.3/README.md)
- **Topic:** Module 11: Service Container & Dependency Injection
- **Purpose:** Inject an SMS implementation into `OrderNotifier` and an Email implementation into `InvoiceNotifier` even though both depend on the same `NotificationChannel` interface.
- **What You'll Learn:** Configuring Laravel contextual binding (`when()->needs()->give()`) and keeping consumer classes decoupled from concrete implementations.

#### [11.4 — Final Challenge: Bakery Checkout](challenges/11.4/README.md)
- **Topic:** Module 11: Service Container & Dependency Injection
- **Purpose:** Build a checkout flow that resolves payment strategies (`cash`, `card`, `wallet`) at runtime via a factory, reads tax once from settings, and dispatches receipts vs alerts on separate channels.
- **What You'll Learn:** Combining interface bindings, request-scoped services, contextual bindings, and the Factory pattern inside Laravel's Service Container.


### Module 12: Queues, Jobs & Events

#### [12.1 — Async Report](challenges/12.1/README.md)
- **Topic:** Module 12: Queues, Jobs & Events
- **Purpose:** Offload slow report generation to a queued job: return `202 Accepted` with a report ID and track status transitions (`queued` -> `processing` -> `done` or `failed`).
- **What You'll Learn:** Dispatching queued jobs, designing asynchronous 202 status-polling APIs, handling job failures cleanly, and asserting dispatches with `Queue::fake()`.

#### [12.2 — Domain Event Listeners](challenges/12.2/README.md)
- **Topic:** Module 12: Queues, Jobs & Events
- **Purpose:** Dispatch an `OrderPlaced` domain event handled by both a synchronous stock-decrement listener and a queued confirmation-email listener via automatic event discovery.
- **What You'll Learn:** Decoupling side effects with Laravel Events and Listeners, combining sync and `ShouldQueue` listeners, and relying on Laravel event auto-discovery.

#### [12.3 — Retry & Backoff](challenges/12.3/README.md)
- **Topic:** Module 12: Queues, Jobs & Events
- **Purpose:** Handle partner API failures smartly in a job: retry transient `503` errors with backoff and `retryUntil`, fail permanent `422` errors immediately, and notify once on final failure.
- **What You'll Learn:** Distinguishing transient vs permanent job errors, using `release()`, `backoff()`, `retryUntil()`, `fail()`, and the `failed()` hook for alerting.

#### [12.4 — Final Challenge: Photo Album Print Shop](challenges/12.4/README.md)
- **Topic:** Module 12: Queues, Jobs & Events
- **Purpose:** Build an end-to-end asynchronous print order flow returning `202`, emitting an event, and running an idempotent retryable printer job with failure notifications.
- **What You'll Learn:** Combining events, queued listeners, job retries, idempotent job execution (no double printing), and terminal failure handling.


### Module 13: Query Optimisation & Data Access

#### [13.1 — Fix N+1](challenges/13.1/README.md)
- **Topic:** Module 13: Query Optimisation & Data Access
- **Purpose:** Eliminate N+1 queries on a posts listing endpoint that displays each post's author and its latest 3 approved comments.
- **What You'll Learn:** Constrained eager loading with selected columns, per-parent limits, excluding unapproved records in SQL, and verifying zero lazy loading with `Model::preventLazyLoading()`.

#### [13.2 — Computed Listing](challenges/13.2/README.md)
- **Topic:** Module 13: Query Optimisation & Data Access
- **Purpose:** Build a paginated, sortable course listing with student counts and latest enrolment timestamps computed directly in SQL without loading enrolments into memory.
- **What You'll Learn:** Using `withCount()`, `withMax()` / correlated subqueries, sorting across paginated pages in SQL, and enforcing fixed query counts.

#### [13.3 — Resumable Export](challenges/13.3/README.md)
- **Topic:** Module 13: Query Optimisation & Data Access
- **Purpose:** Write an Artisan command that streams customers to CSV in primary-key chunks, saves checkpoints, and resumes cleanly after failures without duplicates or skipped rows.
- **What You'll Learn:** Keyset pagination (`chunkById` / `where('id', '>', $lastId)`), keeping memory flat on large datasets, checkpointing progress, and avoiding offset-pagination row-skip bugs.

#### [13.4 — Final Challenge: Podcast Network](challenges/13.4/README.md)
- **Topic:** Module 13: Query Optimisation & Data Access
- **Purpose:** Deliver a podcast network dashboard, sortable show listing, and resumable download CSV export, all within strict SQL query budgets.
- **What You'll Learn:** Combining SQL aggregation, subquery sorting with whitelist validation, query-count budgeting, and keyset-chunked resumable exports.


### Module 14: Transactions, Locking & Concurrency

#### [14.1 — Safe Transfer](challenges/14.1/README.md)
- **Topic:** Module 14: Transactions, Locking & Concurrency
- **Purpose:** Transfer money atomically between two accounts, validating balance inside a transaction, recording a movement, and rolling back completely on any error.
- **What You'll Learn:** Using `DB::transaction()`, performing balance checks inside the transaction boundary, validating edge cases (zero, negative, same account), and guaranteeing atomic rollbacks.

#### [14.2 — Last Ticket](challenges/14.2/README.md)
- **Topic:** Module 14: Transactions, Locking & Concurrency
- **Purpose:** Prevent overselling limited event tickets under concurrent requests by holding a pessimistic row lock across the stock check and booking writes.
- **What You'll Learn:** Applying `lockForUpdate()` inside database transactions, preventing race conditions and negative inventory, and verifying `FOR UPDATE` locking semantics.

#### [14.3 — Idempotent Payment](challenges/14.3/README.md)
- **Topic:** Module 14: Transactions, Locking & Concurrency
- **Purpose:** Protect `POST /api/payments` with an `Idempotency-Key` header so retries return the original response without double-charging while rejecting mismatched payloads.
- **What You'll Learn:** Designing idempotency key storage, hashing/comparing request payloads (422 on mismatch), allowing retries after failed attempts, and guarding against concurrent duplicate charges.

#### [14.4 — Final Challenge: Festival Wallets](challenges/14.4/README.md)
- **Topic:** Module 14: Transactions, Locking & Concurrency
- **Purpose:** Build festival wallet top-ups, stall payments, refunds, and wallet-to-wallet transfers with ledger invariants, row locking, idempotency, and deadlock prevention.
- **What You'll Learn:** Enforcing ledger-sum invariants, preventing double refunds, locking rows in consistent ID order to prevent deadlocks, and combining transactions with idempotency keys.


### Module 15: Advanced Eloquent & Domain Modelling

#### [15.1 — Order State Machine](challenges/15.1/README.md)
- **Topic:** Module 15: Advanced Eloquent & Domain Modelling
- **Purpose:** Model order lifecycle states (`draft`, `paid`, `shipped`, `cancelled`) with an explicit transition map, business guards, history logging, and blocked direct status writes.
- **What You'll Learn:** Implementing domain state machines with PHP Enums, enforcing transition guards (e.g. cannot pay an empty order), recording audit history, and protecting invariants on models.

#### [15.2 — Search Pipeline](challenges/15.2/README.md)
- **Topic:** Module 15: Advanced Eloquent & Domain Modelling
- **Purpose:** Filter property listings by piping a query through configurable filter stage classes registered in `config/property_filters.php`.
- **What You'll Learn:** Using Laravel's `Pipeline` pattern for composable, open-closed query filtering where adding a new filter only requires registering a stage in config.

#### [15.3 — Counter Observer](challenges/15.3/README.md)
- **Topic:** Module 15: Advanced Eloquent & Domain Modelling
- **Purpose:** Maintain a denormalized `open_tasks_count` column on `Project` automatically via an Eloquent Observer whenever tasks are created, updated, moved, or deleted.
- **What You'll Learn:** Writing recursion-free Eloquent Observers, handling cross-parent moves (decrement old project, increment new project), and preserving consistency on transaction rollbacks.

#### [15.4 — Final Challenge: Bike Repair Shop](challenges/15.4/README.md)
- **Topic:** Module 15: Advanced Eloquent & Domain Modelling
- **Purpose:** Combine work-order state transitions with audit history, a pipeline-based multi-filter search, and an observer-maintained open work-order counter per mechanic.
- **What You'll Learn:** Integrating state machines, query pipelines, and model observers cleanly in a single domain-driven Laravel module.


### Module 16: External Integrations & Resilience

#### [16.1 — Cursor Import](challenges/16.1/README.md)
- **Topic:** Module 16: External Integrations & Resilience
- **Purpose:** Build an Artisan command that imports paginated items from a cursor-based external API, upserts by `partner_id`, checkpoints progress, and supports `--max-pages`.
- **What You'll Learn:** Consuming cursor APIs with Laravel's `Http` client, idempotent upserts, checkpointing to resume after HTTP 500 outages, and returning meaningful CLI exit codes.

#### [16.2 — Stale Cache](challenges/16.2/README.md)
- **Topic:** Module 16: External Integrations & Resilience
- **Purpose:** Serve currency exchange rates from cache (fresh for 5 minutes), fall back to stale cached rates with `degraded=true` for up to 1 hour during partner outages, and prevent cache stampedes.
- **What You'll Learn:** Implementing stale-while-error caching, cache locks (`Cache::lock()`) for stampede protection, graceful degradation, and returning 503 once stale data expires.

#### [16.3 — Signed Webhook](challenges/16.3/README.md)
- **Topic:** Module 16: External Integrations & Resilience
- **Purpose:** Secure a webhook receiver by verifying HMAC-SHA256 signatures over timestamp + raw body, rejecting stale timestamps, deduplicating event IDs, and dispatching processing jobs.
- **What You'll Learn:** Constant-time signature verification with `hash_equals()`, replay-attack prevention via timestamp windows, idempotent webhook deduplication, and async webhook processing (202).

#### [16.4 — Final Challenge: Hotel Channel Manager](challenges/16.4/README.md)
- **Topic:** Module 16: External Integrations & Resilience
- **Purpose:** Integrate resumable room syncing, stale-resilient cached availability lookups, and signed idempotent booking webhooks while blocking stray HTTP requests in tests.
- **What You'll Learn:** Combining resilient external API ingestion, caching/invalidation, secure webhooks, and `Http::preventStrayRequests()` in a realistic integration module.


### Module 17: Architecture & Testing Capstone

#### [17.1 — Readiness Endpoint](challenges/17.1/README.md)
- **Topic:** Module 17: Architecture & Testing Capstone
- **Purpose:** Build `/live` (zero-I/O liveness probe) and `/ready` (checking DB, cache, queue, migrations, and downstream service) with structured per-check timings and 200/degraded/503 responses.
- **What You'll Learn:** Designing production-grade Kubernetes/load-balancer health probes, distinguishing critical vs non-critical dependencies, measuring check durations, and avoiding secret leaks.

#### [17.2 — Test Suite](challenges/17.2/README.md)
- **Topic:** Module 17: Architecture & Testing Capstone
- **Purpose:** Author rich model factories (with states and relationships) and an isolated, order-independent feature test suite for a provided subscription application.
- **What You'll Learn:** Writing maintainable Laravel factories and states, designing deterministic tests that pass in random order and individually, and catching regressions (mutation resistance).

#### [17.3 — Batch Command](challenges/17.3/README.md)
- **Topic:** Module 17: Architecture & Testing Capstone
- **Purpose:** Create a safe `renew:subscriptions` console command featuring distributed locking, chunked processing, `--dry-run`, per-record failure isolation, and idempotent re-runs.
- **What You'll Learn:** Building production-safe batch Artisan commands with overlap locks, error isolation, non-zero exit codes on partial failure, dry-run support, and idempotency.

#### [17.4 — Final Challenge: Meal Kit Subscriptions](challenges/17.4/README.md)
- **Topic:** Module 17: Architecture & Testing Capstone
- **Purpose:** Deliver the closing capstone combining idempotent meal-kit renewal commands, backlog-aware readiness checks, and learner-authored factories and tests.
- **What You'll Learn:** Bringing together architecture, operational readiness, safe batch processing, and test-driven confidence across an entire Laravel system.

---

## Author

Created by **Mena Ehab**.
