<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvokableSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_partial_title_search_returns_matches_only(): void
    {
        Book::create(['title' => 'Laravel Up & Running', 'author' => 'Matt Stauffer', 'price' => 45.00]);
        Book::create(['title' => 'Mastering Laravel', 'author' => 'Jane Doe', 'price' => 30.00]);
        Book::create(['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'price' => 35.00]);

        $response = $this->getJson('/api/books/search?q=Laravel');

        $response->assertStatus(200);
        $titles = array_column($response->json(), 'title');
        sort($titles);
        $this->assertSame(['Laravel Up & Running', 'Mastering Laravel'], $titles);
    }

    public function test_max_price_excludes_dearer_books(): void
    {
        Book::create(['title' => 'Laravel Basics', 'author' => 'Author A', 'price' => 25.00]);
        Book::create(['title' => 'Laravel Advanced', 'author' => 'Author B', 'price' => 60.00]);

        $response = $this->getJson('/api/books/search?q=Laravel&max_price=40');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['title' => 'Laravel Basics']);
    }

    public function test_missing_or_short_q_and_invalid_max_price_return_422(): void
    {
        $this->getJson('/api/books/search')->assertStatus(422);
        $this->getJson('/api/books/search?q=a')->assertStatus(422);
        $this->getJson('/api/books/search?q=Laravel&max_price=expensive')->assertStatus(422);
    }

    public function test_no_results_returns_200_with_empty_array(): void
    {
        Book::create(['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'price' => 35.00]);

        $response = $this->getJson('/api/books/search?q=Nonexistent');

        $response->assertStatus(200);
        $this->assertSame([], $response->json());
    }

    public function test_book_show_route_still_works(): void
    {
        $book = Book::create(['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'price' => 35.00]);

        $this->getJson("/api/books/{$book->id}")
            ->assertStatus(200)
            ->assertJsonFragment(['id' => $book->id]);
    }
}
