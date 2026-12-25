<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthorsAndBooksTest extends TestCase
{
    use RefreshDatabase;

    public function test_column_is_named_writer_id(): void
    {
        $this->assertTrue(Schema::hasColumn('books', 'writer_id'));
        $this->assertFalse(Schema::hasColumn('books', 'author_id'));
    }

    public function test_both_relationships_return_correct_records(): void
    {
        $author = Author::create(['name' => 'Ursula K. Le Guin']);
        $book = Book::create([
            'writer_id' => $author->id,
            'title' => 'A Wizard of Earthsea',
        ]);

        $this->assertCount(1, $author->books);
        $this->assertSame($book->id, $author->books->first()->id);

        $this->assertNotNull($book->author);
        $this->assertSame($author->id, $book->author->id);
    }

    public function test_deleting_author_with_books_throws_query_exception(): void
    {
        $author = Author::create(['name' => 'Frank Herbert']);
        Book::create([
            'writer_id' => $author->id,
            'title' => 'Dune',
        ]);

        $this->expectException(QueryException::class);

        $author->delete();
    }

    public function test_author_without_books_can_be_deleted(): void
    {
        $author = Author::create(['name' => 'New Author']);

        $this->assertTrue($author->delete());
        $this->assertDatabaseMissing('authors', ['id' => $author->id]);
    }
}
