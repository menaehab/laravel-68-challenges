<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookstoreCatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_returns_200_and_is_sorted_by_title(): void
    {
        Book::create(['title' => 'Refactoring', 'author' => 'Martin Fowler', 'price' => 45.00]);
        Book::create(['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'price' => 38.50]);
        Book::create(['title' => 'Domain-Driven Design', 'author' => 'Eric Evans', 'price' => 55.00]);

        $response = $this->getJson('/api/books');

        $response->assertStatus(200);

        $titles = array_column($response->json(), 'title');
        $this->assertSame(['Clean Code', 'Domain-Driven Design', 'Refactoring'], $titles);
    }

    public function test_existing_book_returns_200_with_correct_data(): void
    {
        $book = Book::create([
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'price' => 38.50,
        ]);

        $response = $this->getJson("/api/books/{$book->id}");

        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $book->id,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
            ]);
    }

    public function test_missing_id_returns_404(): void
    {
        $this->getJson('/api/books/99999')
            ->assertStatus(404);
    }

    public function test_valid_post_returns_201_and_saves_the_record(): void
    {
        $payload = [
            'title' => 'The Pragmatic Programmer',
            'author' => 'Andrew Hunt',
            'price' => 42.00,
        ];

        $response = $this->postJson('/api/books', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'title' => 'The Pragmatic Programmer',
                'author' => 'Andrew Hunt',
            ]);

        $this->assertDatabaseHas('books', [
            'title' => 'The Pragmatic Programmer',
            'author' => 'Andrew Hunt',
        ]);
    }

    public function test_wrong_method_returns_405(): void
    {
        $this->deleteJson('/api/books')
            ->assertStatus(405);
    }
}
