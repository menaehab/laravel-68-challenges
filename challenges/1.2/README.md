# 1.2 Named Routes & Constraints

**Topic:** Module 1: Routing & Controllers

## Purpose
Define strictly constrained book lookup routes (numeric IDs and 13-digit ISBNs) and permanently redirect a legacy catalogue URL to the current endpoint.

## What You'll Learn
Naming routes for URL generation with `route()`, applying regex/helper route parameter constraints (`whereNumber`, `where`), and configuring HTTP 301 permanent redirects.

## Idea
Route names, parameter constraints and redirects.

## Statement
Create `books.show` accepting numbers only and `books.by-isbn` accepting a 13-digit ISBN, and redirect `/api/catalogue` to `/api/books` with a `301`.

## Detailed Contract

### Database & Model (provided in starter)
- Table `books`: `id`, `title` (string), `author` (string), `isbn` (string 13, unique), `price` (decimal 8,2), `timestamps`.
- Model `App\Models\Book` with `$fillable = ['title', 'author', 'isbn', 'price']`.

### Routes (`routes/api.php`)
| Method | URI | Name | Constraint | Action |
|---|---|---|---|---|
| `GET` | `/api/books` | `books.index` | — | `BookController@index` |
| `GET` | `/api/books/{book}` | `books.show` | digits only (`[0-9]+`) | `BookController@show` |
| `GET` | `/api/books/isbn/{isbn}` | `books.by-isbn` | exactly 13 digits (`[0-9]{13}`) | `BookController@byIsbn` |
| `GET` | `/api/catalogue` | — | — | `301` redirect to `/api/books` |

### Behavior
- `route('books.show', 5)` resolves to `/api/books/5`.
- `GET /api/books/abc` does not match the numeric constraint and returns `404`.
- `GET /api/books/isbn/123456789012` (12 digits) does not match the 13-digit constraint and returns `404`.
- `GET /api/books/isbn/{isbn}` returns `200` with the matching book JSON, or `404` if no book has that ISBN.
- `GET /api/catalogue` returns `301` with `Location` pointing to `/api/books`.

## Test Cases
- [ ] `route('books.show', 5)` builds the correct path
- [ ] `/api/books/abc` returns 404
- [ ] 12-digit ISBN returns 404
- [ ] Valid 13-digit ISBN returns 200 with the matching book
- [ ] `/api/catalogue` returns 301 with the correct Location
