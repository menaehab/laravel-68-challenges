# 1.3 Invokable Search

**Topic:** Module 1: Routing & Controllers

## Purpose
Implement a dedicated single-action search endpoint for filtering books by partial title and maximum price without conflicting with the `{book}` show route.

## What You'll Learn
Creating invokable (`__invoke`) controllers, reading and validating query string parameters, returning 422 on invalid input, and ordering static routes before dynamic parameter routes.

## Idea
A single-action controller that reads query parameters.

## Statement
Create an invokable `SearchBooksController` on `GET /api/books/search?q=&max_price=`. Return `422` if `q` is missing or shorter than 2 characters, or `max_price` is not numeric. The search route must not collide with `{book}`.

## Detailed Contract

### Database & Model (provided in starter)
- Table `books`: `id`, `title` (string), `author` (string), `price` (decimal 8,2), `timestamps`.
- Model `App\Models\Book` with `$fillable = ['title', 'author', 'price']`.

### Routes (`routes/api.php`)
| Method | URI | Action |
|---|---|---|
| `GET` | `/api/books/search` | `SearchBooksController` (invokable) |
| `GET` | `/api/books/{book}` | `BookController@show` (already provided in starter) |

> **Note:** Register `/books/search` before `/books/{book}` (or constrain `{book}` to numbers) so `/api/books/search` is never captured as `{book}`.

### Validation & Filtering
- `q`: `required|string|min:2`
- `max_price`: `nullable|numeric|min:0`
- Invalid query parameters return `422 Unprocessable Entity`.
- Matches books whose `title` contains `q` (case-insensitive substring match).
- When `max_price` is provided, only includes books with `price <= max_price`.
- Returns `200 OK` with a JSON array of matching books (or `[]` when there are no matches).

## Test Cases
- [ ] Partial title search returns matches only
- [ ] `max_price` excludes dearer books
- [ ] Missing or too-short `q` returns 422
- [ ] Non-numeric `max_price` returns 422
- [ ] No results returns 200 with an empty array
- [ ] `/api/books/{book}` still works alongside `/api/books/search`
