<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class NamedRoutesAndConstraintsTest extends TestCase
{
    use RefreshDatabase;

    public function test_route_helper_builds_correct_books_show_path(): void
    {
        $this->assertTrue(Route::has('books.show'), 'Route "books.show" is not defined.');
        $this->assertSame('/api/books/5', route('books.show', 5, false));
    }

    public function test_non_numeric_book_id_returns_404(): void
    {
        $this->getJson('/api/books/abc')
            ->assertStatus(404);
    }

    public function test_twelve_digit_isbn_returns_404(): void
    {
        $this->assertTrue(Route::has('books.by-isbn'), 'Route "books.by-isbn" is not defined.');

        $this->getJson('/api/books/isbn/123456789012')
            ->assertStatus(404);
    }

    public function test_valid_thirteen_digit_isbn_returns_matching_book(): void
    {
        $book = Book::create([
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'isbn' => '9780132350884',
            'price' => 39.99,
        ]);

        $this->assertTrue(Route::has('books.by-isbn'), 'Route "books.by-isbn" is not defined.');

        $response = $this->getJson(route('books.by-isbn', $book->isbn));

        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $book->id,
                'isbn' => '9780132350884',
            ]);
    }

    public function test_catalogue_redirects_permanently_to_books(): void
    {
        $response = $this->get('/api/catalogue');

        $response->assertStatus(301);
        $location = (string) $response->headers->get('Location');
        $this->assertStringEndsWith('/api/books', $location);
    }
}
