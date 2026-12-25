# 1.1 Bookstore Catalogue API

**Topic:** Module 1: Routing & Controllers

## Purpose
Build a RESTful book catalogue API with endpoints to list books sorted by title, fetch a single book by ID, and create new books.

## What You'll Learn
Wiring API routes to controller actions, implicit route model binding, basic Eloquent querying and creation, and returning proper HTTP status codes (200, 201, 404, 405).

## Idea
Wire routes to controller actions and read data with Eloquent.

## Statement
Build `BookController` with `GET /api/books` (books sorted by `title`), `GET /api/books/{book}` using implicit route model binding, and `POST /api/books` to add a book (`title`, `author`, `price`).

## Detailed Contract

### Database & Model (provided in starter)
- Table `books`: `id`, `title` (string), `author` (string), `price` (decimal 8,2), `timestamps`.
- Model `App\Models\Book` with `$fillable = ['title', 'author', 'price']`.

### Routes (`routes/api.php`)
| Method | URI | Controller Action | Success Status |
|---|---|---|---|
| `GET` | `/api/books` | `BookController@index` | `200 OK` |
| `GET` | `/api/books/{book}` | `BookController@show` | `200 OK` / `404 Not Found` |
| `POST` | `/api/books` | `BookController@store` | `201 Created` |

### Behavior
- **`GET /api/books`**: Returns a JSON array of all books ordered by `title` ascending.
- **`GET /api/books/{book}`**: Uses implicit model binding (`Book $book`). Returns the book JSON (`200`), or `404` when the ID does not exist.
- **`POST /api/books`**: Validates `title` (`required|string`), `author` (`required|string`), and `price` (`required|numeric|min:0`), persists the book, and returns the created book JSON with status `201`.
- Calling an unsupported HTTP method (e.g. `DELETE /api/books`) returns `405 Method Not Allowed`.

## Test Cases
- [ ] List returns 200 and is sorted by title
- [ ] Existing book returns 200 with correct data
- [ ] Missing id returns 404
- [ ] Valid POST returns 201 and saves the record
- [ ] Wrong method returns 405
