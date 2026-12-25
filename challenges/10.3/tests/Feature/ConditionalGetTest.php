<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ConditionalGetTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_request_gives_200_with_etag(): void
    {
        Article::factory()->count(3)->create();

        $response = $this->getJson('/api/articles');

        $response->assertOk()
            ->assertJsonCount(3, 'data');

        $this->assertNotEmpty($response->headers->get('ETag'));
    }

    public function test_matching_if_none_match_gives_304_with_no_body(): void
    {
        Article::factory()->count(2)->create();

        $etag = $this->getJson('/api/articles')
            ->assertOk()
            ->headers->get('ETag');

        $response = $this->withHeader('If-None-Match', $etag)
            ->getJson('/api/articles');

        $response->assertStatus(304);
        $this->assertSame('', $response->getContent());
    }

    public function test_304_runs_exactly_one_query(): void
    {
        Article::factory()->count(5)->create();

        $etag = $this->getJson('/api/articles')
            ->assertOk()
            ->headers->get('ETag');

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->withHeader('If-None-Match', $etag)
            ->getJson('/api/articles')
            ->assertStatus(304);

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertCount(1, $queries, 'Expected 304 response to execute exactly 1 aggregate query.');
    }

    public function test_update_or_delete_changes_the_etag(): void
    {
        $articles = Article::factory()->count(2)->create();

        $initialEtag = $this->getJson('/api/articles')
            ->assertOk()
            ->headers->get('ETag');

        $this->travel(2)->seconds();
        $articles[0]->update(['title' => 'Updated Title']);

        $afterUpdateResponse = $this->withHeader('If-None-Match', $initialEtag)
            ->getJson('/api/articles')
            ->assertOk();

        $updatedEtag = $afterUpdateResponse->headers->get('ETag');
        $this->assertNotSame($initialEtag, $updatedEtag);

        $articles[1]->delete();

        $afterDeleteResponse = $this->withHeader('If-None-Match', $updatedEtag)
            ->getJson('/api/articles')
            ->assertOk();

        $deletedEtag = $afterDeleteResponse->headers->get('ETag');
        $this->assertNotSame($updatedEtag, $deletedEtag);
    }

    public function test_cache_control_follows_config(): void
    {
        Article::factory()->create();

        config(['etag.max_age' => 180]);

        $response = $this->getJson('/api/articles')->assertOk();
        $cacheControl = (string) $response->headers->get('Cache-Control');

        $this->assertStringContainsString('max-age=180', $cacheControl);
    }
}
