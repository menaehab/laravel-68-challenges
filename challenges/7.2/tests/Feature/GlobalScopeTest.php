<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_drafts_are_not_listed(): void
    {
        $author = User::factory()->create();

        $published = Article::create([
            'author_id' => $author->id,
            'title' => 'Published Post',
            'body' => 'Body',
            'published_at' => now()->subHour(),
        ]);

        Article::create([
            'author_id' => $author->id,
            'title' => 'Draft Post',
            'body' => 'Body',
            'published_at' => null,
        ]);

        Article::create([
            'author_id' => $author->id,
            'title' => 'Scheduled Post',
            'body' => 'Body',
            'published_at' => now()->addDay(),
        ]);

        $response = $this->getJson('/api/articles');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $published->id);
    }

    public function test_showing_a_draft_returns_404(): void
    {
        $author = User::factory()->create();

        $draft = Article::create([
            'author_id' => $author->id,
            'title' => 'Secret Draft',
            'body' => 'Body',
            'published_at' => null,
        ]);

        $this->getJson("/api/articles/{$draft->id}")
            ->assertNotFound();
    }

    public function test_admin_sees_everything(): void
    {
        $author = User::factory()->create();

        Article::create([
            'author_id' => $author->id,
            'title' => 'Published',
            'body' => 'Body',
            'published_at' => now()->subMinute(),
        ]);

        Article::create([
            'author_id' => $author->id,
            'title' => 'Draft',
            'body' => 'Body',
            'published_at' => null,
        ]);

        $this->getJson('/api/admin/articles')
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_author_articles_relation_applies_global_scope(): void
    {
        $author = User::factory()->create();

        $published = Article::create([
            'author_id' => $author->id,
            'title' => 'Visible',
            'body' => 'Body',
            'published_at' => now()->subMinute(),
        ]);

        Article::create([
            'author_id' => $author->id,
            'title' => 'Hidden Draft',
            'body' => 'Body',
            'published_at' => null,
        ]);

        $articles = $author->articles;

        $this->assertCount(1, $articles);
        $this->assertSame($published->id, $articles->first()->id);
    }
}
