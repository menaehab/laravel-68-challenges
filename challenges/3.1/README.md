# 3.1 Authors & Books

**Topic:** Module 3: Eloquent Relationships

## Purpose
Connect `Author` and `Book` through a non-conventional `writer_id` foreign key and prevent deleting authors who still have books.

## What You'll Learn
Defining `hasMany` and `belongsTo` with explicit foreign key names and enforcing database-level `restrictOnDelete()` referential integrity.

## Idea
`hasMany` and `belongsTo` on an explicit foreign key with a database delete restriction.

## Statement
Link `Author` to `Book` through `writer_id` and use `restrictOnDelete` so an author with books cannot be deleted.

## Detailed Contract

### Migration (`database/migrations/2026_01_01_000001_create_authors_and_books_tables.php`)
- **`authors` table**: `id`, `name` (string), `timestamps`.
- **`books` table**:
  - `id`
  - `writer_id` (`foreignId('writer_id')->constrained('authors')->restrictOnDelete()`) — must be named `writer_id`, not `author_id`
  - `title` (string)
  - `timestamps`

### Models
- **`App\Models\Author`**:
  - `$fillable = ['name']`
  - `books(): HasMany` referencing `Book::class` with foreign key `'writer_id'`
- **`App\Models\Book`**:
  - `$fillable = ['writer_id', 'title']`
  - `author(): BelongsTo` referencing `Author::class` with foreign key `'writer_id'`

## Test Cases
- [ ] Both `$author->books` and `$book->author` return the correct records
- [ ] Deleting an author with books throws `QueryException`
- [ ] An author without books can be deleted
- [ ] The foreign key column on `books` is really named `writer_id`
