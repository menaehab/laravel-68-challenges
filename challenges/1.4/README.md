# 1.4 Final Challenge: Lending Library

**Topic:** Module 1: Routing & Controllers

## Purpose
Build a complete library members and loans API supporting nested member-loan lookups, creating loans, returning loans via PATCH, and an overdue report.

## What You'll Learn
Combining nested routes, scoped route model binding, named routes, PATCH state updates, invokable reporting controllers, and input validation in one cohesive module.

## Idea
Combines every idea in Module 1: resource & nested routes, scoped bindings, named routes, and an invokable report controller.

## Statement
Build a members and loans API: show a member and their loans (nested route), create a loan (`201`), return it with `PATCH`, and serve an overdue report from an invokable controller.

## Detailed Contract

### Database & Models (provided in starter)
- `members`: `id`, `name`, `email` (unique), `timestamps`.
- `loans`: `id`, `member_id` (foreign key -> `members.id`), `book_title`, `due_at` (timestamp), `returned_at` (nullable timestamp), `timestamps`.
- `App\Models\Member` has `loans(): HasMany`.
- `App\Models\Loan` has `member(): BelongsTo`.

### Required Routes (`routes/api.php`)
| Method | URI | Name | Controller Action |
|---|---|---|---|
| `GET` | `/api/members/{member}` | `members.show` | `MemberController@show` |
| `GET` | `/api/members/{member}/loans/{loan}` | `members.loans.show` | `LoanController@show` (scoped) |
| `POST` | `/api/members/{member}/loans` | `members.loans.store` | `LoanController@store` |
| `PATCH` | `/api/members/{member}/loans/{loan}/return` | `members.loans.return` | `LoanController@returnLoan` (scoped) |
| `GET` | `/api/reports/overdue-loans` | `reports.overdue-loans` | `OverdueLoansReportController` (invokable) |

### Behavior
- **`GET /api/members/{member}`**: Returns `200` with the member JSON including their `loans` array.
- **`GET /api/members/{member}/loans/{loan}`**: Uses scoped route model binding (`scopeBindings()`). Returns `200` with the loan if it belongs to `{member}`, or `404` if `{loan}` belongs to another member.
- **`POST /api/members/{member}/loans`**: Validates `book_title` (`required|string`) and `due_at` (`required|date`), creates the loan for `{member}`, and returns `201` with the created loan JSON.
- **`PATCH /api/members/{member}/loans/{loan}/return`**: Uses scoped binding. If `returned_at` is already set, returns `422`. Otherwise sets `returned_at` to `now()`, saves, and returns `200` with the updated loan JSON.
- **`GET /api/reports/overdue-loans?days=`**: Invokable controller. Validates optional `days` (`nullable|integer|min:0`; negative or non-integer values return `422`). Defaults to `0` days. Returns `200` with a JSON array of unreturned loans (`returned_at IS NULL`) whose `due_at <= now()->subDays($days)`.

## Test Cases
- [ ] Show member includes their loans
- [ ] Creating a loan returns 201 and saves it
- [ ] Loan requested under the wrong member returns 404 (scoped binding)
- [ ] Returning a loan sets `returned_at`
- [ ] Returning twice gives 422
- [ ] Overdue report filters properly and negative `days` gives 422
- [ ] All routes have the required names
